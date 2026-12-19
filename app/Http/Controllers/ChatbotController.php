<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\ResearchPaper;
use App\Models\User;
use App\Models\Assignment;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        return view('chatbot.index');
    }

    public function query(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userId = Auth::id();
        $user = Auth::user();
        $message = trim($request->input('message'));
        $sessionId = $request->input('session_id', Str::uuid()->toString());

        // 1. Get NLP intent & entity analysis
        $nlpResponse = $this->aiService->queryChatbot($message, $userId);

        $intent = $nlpResponse['intent'] ?? 'unknown';
        $action = $nlpResponse['action'] ?? 'list_books';
        $entity = $nlpResponse['entity'] ?? null;
        $language = $nlpResponse['language'] ?? 'en';
        $botReply = '';

        // 2. Database-driven responses according to user question
        if ($action === 'greeting') {
            $user = Auth::user();
            $userName = $user ? ', ' . $user->name : '';
            $botReply = $language === 'ne'
                ? "नमस्ते{$userName}! 🙏 म केन्द्रीय पुस्तकालयको डिजिटल सहायक हुँ। म तपाईंलाई पुस्तकालयका निम्न विवरणहरूमा मद्दत गर्न सक्छु:\n\n" .
                  "1. 📍 किताबको स्थान (उदा: 'Where is Introduction to Algorithms?')\n" .
                  "2. 📅 बुझाउन बाँकी किताब र म्याद (उदा: 'Do I have any overdue books?')\n" .
                  "3. 💰 जरिवाना विवरण (उदा: 'What is my fine?')\n" .
                  "4. 📖 पुस्तक तथा अनुसन्धान पत्र खोज्ने (उदा: 'Books on Database Systems')\n" .
                  "5. 🏛️ पुस्तकालय समय र नियमहरू (उदा: 'Library hours')"
                : "Hello{$userName}! 👋 Welcome to the Central Library Assistant. I am directly connected to the library catalog and records. You can ask me:\n\n" .
                  "1. 📍 Book Locations: e.g. 'Where is Introduction to Algorithms?' or 'Where is Clean Code?'\n" .
                  "2. 📅 Active Loans & Due Dates: e.g. 'Do I have any overdue books?' or 'When are my books due?'\n" .
                  "3. 💰 Fines & Dues: e.g. 'What is my fine?' or 'Do I have any unpaid fees?'\n" .
                  "4. 📖 Catalog Inquiries: e.g. 'Books on Database Systems' or 'AI books'\n" .
                  "5. 🏛️ Library Rules & Timings: e.g. 'What are the library hours?'";
        } elseif ($action === 'search_location') {
            $searchTerm = $entity ?: $message;
            $cleanTerm = trim(preg_replace('/\b(where|is|the|book|called|location|shelf|rack|of|in|a|an|find|कहाँ|छ|कुन|शेल्फ|र्याक|र्‍याक|किताब)\b/ui', '', $searchTerm));
            if (empty($cleanTerm) || mb_strlen($cleanTerm) < 2) {
                $cleanTerm = $searchTerm;
            }

            $booksQuery = Book::with(['location', 'author', 'subject'])
                ->where(function ($q) use ($cleanTerm) {
                    $q->where('title', 'like', "%{$cleanTerm}%")
                      ->orWhere('keywords', 'like', "%{$cleanTerm}%")
                      ->orWhere('book_code', 'like', "%{$cleanTerm}%")
                      ->orWhereHas('subject', fn ($sq) => $sq->where('name', 'like', "%{$cleanTerm}%"))
                      ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', "%{$cleanTerm}%"));
                });

            if ($user && !$user->hasRole(['admin', 'librarian', 'staff'])) {
                \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
            }

            $books = $booksQuery->take(3)->get();

            if ($books->isNotEmpty()) {
                $locations = $books->map(function ($b) {
                    $loc = $b->location;
                    $locText = $loc ? "{$loc->shelf}, {$loc->rack}" . ($loc->section ? " ({$loc->section})" : '') : 'Main Circulation Desk';
                    $status = $b->available_copies > 0 ? "🟢 {$b->available_copies} of {$b->total_copies} copies available" : "🔴 All copies checked out";
                    return "📚 \"{$b->title}\"\n   • Location: {$locText}\n   • Author: {$b->author->name}\n   • Call Code: {$b->book_code}\n   • Status: {$status}";
                })->join("\n\n");

                $botReply = $language === 'ne'
                    ? "पुस्तकालयमा किताबको भौतिक स्थान निम्न अनुसार छ:\n\n{$locations}"
                    : "Here is the exact physical shelf location in the library:\n\n{$locations}";
            } else {
                $sampleQuery = Book::with('location')->where('available_copies', '>', 0);
                if ($user && !$user->hasRole(['admin', 'librarian', 'staff'])) {
                    \App\Support\AcademicProgramManager::applyBookProgramFilter($sampleQuery, $user);
                }
                $availableSamples = $sampleQuery->take(3)->get();
                $sampleList = $availableSamples->map(fn ($b) => "• \"{$b->title}\" → {$b->location?->shelf}, {$b->location?->rack}")->join("\n");

                $botReply = $language === 'ne'
                    ? "माफ गर्नुहोस्, '{$cleanTerm}' सँग मिल्ने किताब फेला परेन। हाल शेल्फमा उपलब्ध केही किताबहरू:\n{$sampleList}"
                    : "Sorry, I couldn't locate any book matching '{$cleanTerm}'. Here are popular books currently on shelves:\n{$sampleList}";
            }
        } elseif ($action === 'due_books') {
            if ($userId) {
                $dues = Borrowing::with(['bookCopy.book.author'])
                    ->where('user_id', $userId)
                    ->whereIn('status', ['issued', 'overdue'])
                    ->get();

                if ($dues->isNotEmpty()) {
                    $list = $dues->map(function ($b) {
                        $bookTitle = $b->bookCopy?->book?->title ?? 'Library Book';
                        $author = $b->bookCopy?->book?->author?->name ?? 'Author';
                        $copyCode = $b->bookCopy?->copy_code ?? '';
                        $dueDate = \Carbon\Carbon::parse($b->due_date);
                        $isOverdue = $b->status === 'overdue' || $dueDate->isPast();

                        if ($isOverdue) {
                            $daysLate = max(1, (int) abs($dueDate->diffInDays(now())));
                            $fine = $daysLate * 5;
                            return "⚠️ OVERDUE: \"{$bookTitle}\" ({$copyCode})\n   • Due Date: {$b->due_date} ({$daysLate} day(s) overdue)\n   • Fine: Approx. Rs. {$fine}\n   • Author: {$author}";
                        } else {
                            $daysLeft = (int) now()->diffInDays($dueDate, false);
                            $diffStr = $daysLeft == 0 ? 'Due Today' : "Due in {$daysLeft} day(s)";
                            return "📅 ACTIVE LOAN: \"{$bookTitle}\" ({$copyCode})\n   • Due Date: {$b->due_date} ({$diffStr})\n   • Author: {$author}";
                        }
                    })->join("\n\n");

                    $botReply = $language === 'ne'
                        ? "तपाईंको बुझाउन बाँकी किताबहरूको विवरण:\n\n{$list}\n\nकृपया समयमै किताब फिर्ता गरी जरिवानाबाट बच्नुहोस्।"
                        : "Here are your active borrowed books and return deadlines:\n\n{$list}\n\nPlease renew or return your books before the due date to avoid fines.";
                } else {
                    $returnedCount = Borrowing::where('user_id', $userId)->where('status', 'returned')->count();
                    $botReply = $language === 'ne'
                        ? "तपाईंसँग हाल कुनै सापटी किताबहरू बाँकी छैनन्। (तपाईंले पहिले {$returnedCount} वटा किताब पढिसक्नुभएको छ।)"
                        : "You currently have no active borrowed books! (You have previously returned {$returnedCount} book(s) in good standing.)";
                }
            } else {
                $botReply = $language === 'ne'
                    ? "तपाईंको सापटी किताबहरू हेर्न कृपया पहिले आफ्नो विद्यार्थी वा शिक्षक खातामा लगइन गर्नुहोस्।"
                    : "Please log in to your account to view your active borrowed books and deadlines.";
            }
        } elseif ($action === 'fine_inquiry') {
            if ($userId) {
                $fines = Fine::with('borrowing.bookCopy.book')
                    ->where('user_id', $userId)
                    ->get();

                $unpaidFines = $fines->where('paid_status', 'unpaid');
                $totalUnpaid = $unpaidFines->sum('fine_amount');
                $totalPaid = $fines->where('paid_status', 'paid')->sum('fine_amount');

                if ($totalUnpaid > 0) {
                    $breakdown = $unpaidFines->map(function ($f) {
                        $bookTitle = $f->borrowing?->bookCopy?->book?->title ?? 'Overdue Item';
                        return "• \"{$bookTitle}\": Rs. {$f->fine_amount} ({$f->reason})";
                    })->join("\n");

                    $botReply = $language === 'ne'
                        ? "💰 तपाईंको बाँकी जरिवाना: रु. {$totalUnpaid}\n\nविवरण:\n{$breakdown}\n\nकृपया पुस्तकालयको सर्कुलेसन काउन्टरमा गई बक्यौता भुक्तानी गर्नुहोस्।"
                        : "💰 Outstanding Fine: Rs. {$totalUnpaid}\n\nBreakdown:\n{$breakdown}\n\nPlease visit the circulation desk to settle your dues.";
                } else {
                    $paidNote = $totalPaid > 0 ? " (Past cleared fines: Rs. {$totalPaid})" : "";
                    $botReply = $language === 'ne'
                        ? "🎉 राम्रो खबर! तपाईंसँग कुनै बाँकी जरिवाना छैन।{$paidNote}"
                        : "🎉 Great news! You have no outstanding fines on your account.{$paidNote}";
                }
            } else {
                $botReply = $language === 'ne'
                    ? "आफ्नो जरिवाना हेर्न कृपया पहिले लगइन गर्नुहोस्।"
                    : "Please log in to your account to check your fine balance.";
            }
        } elseif ($action === 'my_profile') {
            if ($userId) {
                $user = User::with(['student', 'faculty', 'staff', 'roles'])->find($userId);
                $roleName = $user->roles->first()?->name ?? 'Student';

                // Gather detailed profile data from related models
                $student   = $user->student;
                $faculty   = $user->faculty;
                $staff     = $user->staff;
                $profile   = $student ?? $faculty ?? $staff;

                $program    = $student?->department ?? $faculty?->department ?? $staff?->department ?? 'General';
                $semester   = $student?->semester ?? 'N/A';
                $studentId  = $student?->student_id ?? null;
                $phone      = $user->phone ?? $profile?->phone ?? 'N/A';
                $email      = $user->email ?? 'N/A';
                $address    = $student?->address ?? 'N/A';
                $status     = $user->is_active ? 'Active ✅' : 'Inactive ❌';
                $approvalStatus = ucfirst($user->approval_status ?? 'approved');

                $activeLoans   = Borrowing::where('user_id', $userId)->whereIn('status', ['issued', 'overdue'])->count();
                $returnedCount = Borrowing::where('user_id', $userId)->where('status', 'returned')->count();
                $unpaidDues    = Fine::where('user_id', $userId)->where('paid_status', 'unpaid')->sum('fine_amount');

                if ($language === 'ne') {
                    $botReply  = "👤 तपाईंको पुस्तकालय खाताको पूर्ण विवरण:\n\n";
                    $botReply .= "━━━━━━━━━━━━━━━━━━━━\n";
                    $botReply .= "• नाम: {$user->name}\n";
                    $botReply .= "• सदस्यता आईडी: {$user->formatted_member_id}\n";
                    if ($studentId) $botReply .= "• विद्यार्थी आईडी: {$studentId}\n";
                    $botReply .= "• भूमिका: " . ucfirst($roleName) . "\n";
                    $botReply .= "• कार्यक्रम/संकाय: {$program}\n";
                    $botReply .= "• तह/सेमेस्टर: {$semester}\n";
                    $botReply .= "• ठेगाना: {$address}\n";
                    $botReply .= "• फोन: {$phone}\n";
                    $botReply .= "• इमेल: {$email}\n";
                    $botReply .= "━━━━━━━━━━━━━━━━━━━━\n";
                    $botReply .= "📚 पुस्तकालय गतिविधि:\n";
                    $botReply .= "• खाता स्थिति: {$status}\n";
                    $botReply .= "• सदस्यता स्थिति: {$approvalStatus}\n";
                    $botReply .= "• सक्रिय सापटी: {$activeLoans} किताब\n";
                    $botReply .= "• फिर्ता गरिएका किताबहरू: {$returnedCount}\n";
                    $botReply .= "• बाँकी जरिवाना: रु. {$unpaidDues}";
                } else {
                    $botReply  = "👤 Your Library Account — Full Profile:\n\n";
                    $botReply .= "━━━━━━━━━━━━━━━━━━━━\n";
                    $botReply .= "• Name: {$user->name}\n";
                    $botReply .= "• Member ID: {$user->formatted_member_id}\n";
                    if ($studentId) $botReply .= "• Student ID: {$studentId}\n";
                    $botReply .= "• Role: " . ucfirst($roleName) . "\n";
                    $botReply .= "• Program/Faculty: {$program}\n";
                    $botReply .= "• Semester: {$semester}\n";
                    $botReply .= "• Address: {$address}\n";
                    $botReply .= "• Phone: {$phone}\n";
                    $botReply .= "• Email: {$email}\n";
                    $botReply .= "━━━━━━━━━━━━━━━━━━━━\n";
                    $botReply .= "📚 Library Activity:\n";
                    $botReply .= "• Account Status: {$status}\n";
                    $botReply .= "• Membership: {$approvalStatus}\n";
                    $botReply .= "• Active Loans: {$activeLoans} book(s)\n";
                    $botReply .= "• Books Returned: {$returnedCount}\n";
                    $botReply .= "• Outstanding Fine: Rs. {$unpaidDues}";
                }
            } else {
                $botReply = "Please log in to see your profile and membership details.";
            }
        } elseif ($action === 'assignments') {
            $assignments = Assignment::with('course')
                ->where('due_date', '>=', now()->subDays(1))
                ->orderBy('due_date', 'asc')
                ->take(3)
                ->get();

            if ($assignments->isNotEmpty()) {
                $list = $assignments->map(function ($a) {
                    $due = \Carbon\Carbon::parse($a->due_date)->format('M d, Y');
                    $course = $a->course?->name ?? 'Course';
                    return "📝 \"{$a->title}\" ({$course})\n   • Due Date: {$due}\n   • Points: {$a->total_points}";
                })->join("\n\n");

                $botReply = $language === 'ne'
                    ? "तपाईंको आगामी असाइनमेन्टहरू:\n\n{$list}"
                    : "Here are upcoming course assignments:\n\n{$list}";
            } else {
                $botReply = $language === 'ne'
                    ? "हाल तपाईंको कुनै पेन्डिङ असाइनमेन्ट छैन।"
                    : "You currently have no pending course assignments!";
            }
        } elseif ($action === 'library_rules') {
            $botReply = $language === 'ne'
                ? "🏛️ केन्द्रीय पुस्तकालय नियम तथा समय तालिका:\n\n" .
                  "• खुल्ने समय: आइतबार देखि शुक्रबार, बिहान ८:०० देखि साँझ ६:०० बजेसम्म (शनिबार तथा सार्वजनिक बिदा बन्द)\n" .
                  "• सापटी सुविधा:\n" .
                  "  - विद्यार्थी: ३ वटा किताब (१४ दिनका लागि)\n" .
                  "  - प्राध्यापक: ५ वटा किताब (३० दिनका लागि)\n" .
                  "• नवीकरण: अन्य कसैले रिजर्भ नगरेको खण्डमा १ पटक नवीकरण गर्न सकिन्छ\n" .
                  "• विलम्ब शुल्क: म्याद नाघेको प्रत्येक दिन रु. ५ प्रति किताब\n" .
                  "• सम्पर्क: library@college.edu.np | +977-9851012345"
                : "🏛️ Central Library Hours & Borrowing Guidelines:\n\n" .
                  "• Operating Hours: Sunday to Friday, 8:00 AM – 6:00 PM (Closed Saturdays & Official Holidays)\n" .
                  "• Borrowing Limits:\n" .
                  "  - Students: Up to 3 books for 14 days\n" .
                  "  - Faculty: Up to 5 books for 30 days\n" .
                  "• Renewals: Permitted once if no other member has placed a hold\n" .
                  "• Overdue Fines: Rs. 5 per day per overdue book\n" .
                  "• Location: Central Campus Library Building, Block C\n" .
                  "• Contact: library@college.edu.np | +977-9851012345";
        } elseif ($action === 'recommend_papers' || $action === 'latest_papers') {
            $cleanTerm = trim(preg_replace('/\b(recommend|show|find|search|papers?|about|on|for|latest)\b/i', '', $entity ?: $message));
            $query = ResearchPaper::query();
            if (!empty($cleanTerm)) {
                $query->where(function ($q) use ($cleanTerm) {
                    $q->where('title', 'like', "%{$cleanTerm}%")
                      ->orWhere('keywords', 'like', "%{$cleanTerm}%")
                      ->orWhere('abstract', 'like', "%{$cleanTerm}%")
                      ->orWhere('department', 'like', "%{$cleanTerm}%");
                });
            }
            $papers = $query->orderBy('publication_year', 'desc')->take(4)->get();

            if ($papers->isNotEmpty()) {
                $list = $papers->map(function ($p) {
                    return "📄 \"{$p->title}\" ({$p->publication_year})\n   • Authors: {$p->authors}\n   • Department: {$p->department} • Downloads: {$p->download_count}";
                })->join("\n\n");

                $botReply = $language === 'ne'
                    ? "पुस्तकालयको शोधपत्र भण्डारबाट फेला परेका अनुसन्धान पत्रहरू:\n\n{$list}"
                    : "Here are relevant research papers from the academic repository:\n\n{$list}";
            } else {
                $samples = ResearchPaper::take(3)->get();
                $sampleList = $samples->map(fn ($p) => "• \"{$p->title}\" by {$p->authors}")->join("\n");
                $botReply = $language === 'ne'
                    ? "माफ गर्नुहोस्, '{$cleanTerm}' सँग मिल्ने शोधपत्र भेटिएन। हाल उपलब्ध शोधपत्रहरू:\n{$sampleList}"
                    : "No papers specifically matched '{$cleanTerm}'. Here are available papers in the repository:\n{$sampleList}";
            }
        } else {
            // Default: 'list_books' or general catalog query
            $cleanTerm = trim(preg_replace('/\b(list|show|me|do|you|have|available|books?|on|about|for|please|search|find|give)\b/i', '', $entity ?: $message));

            $query = Book::with(['author', 'subject', 'category', 'location']);
            if ($user && !$user->hasRole(['admin', 'librarian', 'staff'])) {
                \App\Support\AcademicProgramManager::applyBookProgramFilter($query, $user);
            }
            if (!empty($cleanTerm) && mb_strlen($cleanTerm) >= 2) {
                $query->where(function ($q) use ($cleanTerm) {
                    $q->where('title', 'like', "%{$cleanTerm}%")
                      ->orWhere('keywords', 'like', "%{$cleanTerm}%")
                      ->orWhere('description', 'like', "%{$cleanTerm}%")
                      ->orWhereHas('subject', fn ($sq) => $sq->where('name', 'like', "%{$cleanTerm}%"))
                      ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', "%{$cleanTerm}%"))
                      ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$cleanTerm}%"));
                });
            }

            $books = $query->take(4)->get();

            if ($books->isNotEmpty()) {
                $list = $books->map(function ($b) {
                    $status = $b->available_copies > 0 ? "🟢 {$b->available_copies} available" : "🔴 Checked out";
                    $shelf = $b->location ? " [{$b->location->shelf}, {$b->location->rack}]" : "";
                    return "📖 \"{$b->title}\" by {$b->author->name}\n   • Subject: {$b->subject->name}{$shelf} • {$status}";
                })->join("\n\n");

                $header = !empty($cleanTerm)
                    ? ($language === 'ne' ? "'{$cleanTerm}' सँग सम्बन्धित पुस्तकहरू:" : "Books matching '{$cleanTerm}':")
                    : ($language === 'ne' ? "पुस्तकालयमा उपलब्ध मुख्य पुस्तकहरू:" : "Available books in the library catalog:");

                $botReply = "{$header}\n\n{$list}";
            } else {
                $popQuery = Book::with(['author', 'subject']);
                if ($user && !$user->hasRole(['admin', 'librarian', 'staff'])) {
                    \App\Support\AcademicProgramManager::applyBookProgramFilter($popQuery, $user);
                }
                $popular = $popQuery->take(3)->get();
                $popList = $popular->map(fn ($b) => "• \"{$b->title}\" by {$b->author->name} ({$b->subject->name})")->join("\n");

                $botReply = $language === 'ne'
                    ? "माफ गर्नुहोस्, '{$cleanTerm}' सँग मिल्ने किताब फेला परेन। तपाईं यी पुस्तकहरू हेर्न सक्नुहुन्छ:\n{$popList}"
                    : "I couldn't find books matching '{$cleanTerm}'. Here are popular books available in the catalog:\n{$popList}";
            }
        }

        // 3. Save chat interaction log
        try {
            ChatbotLog::create([
                'user_id' => $userId,
                'query' => $message,
                'response' => $botReply,
                'intent' => $intent,
                'confidence' => $nlpResponse['confidence'] ?? 0.9,
                'language' => $language,
                'session_id' => $sessionId,
            ]);
        } catch (\Throwable $e) {
            // Ignore log save issues
        }

        return response()->json([
            'success' => true,
            'reply' => $botReply,
            'intent' => $intent,
            'language' => $language,
            'session_id' => $sessionId,
        ]);
    }
}

