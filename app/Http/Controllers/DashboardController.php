<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\ResearchPaper;
use App\Models\Borrowing;
use App\Models\BookReturn;
use App\Models\Reservation;
use App\Models\Fine;
use App\Models\ChatbotLog;
use App\Models\SearchHistory;
use App\Services\AIService;
use App\Jobs\GenerateBookRecommendations;
use App\Jobs\GeneratePaperRecommendations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index(bool $preview = false)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $this->checkAndSendDueReminders();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('librarian')) {
            return $this->librarianDashboard();
        } elseif ($user->hasRole('staff') || $user->hasRole('faculty') || $user->staff || $user->faculty) {
            return $this->staffDashboard($user, $preview);
        } else {
            return $this->userDashboard($user, $preview);
        }
    }

    /**
     * Preview a user's dashboard as an admin (per-request only — no session swap).
     *
     * onceUsingId() resolves Auth::user() as the target user for THIS request
     * only. The admin's real session is never changed, so they cannot get
     * "stuck" acting as another user.
     */
    public function viewAs(User $user)
    {
        Auth::onceUsingId($user->id);

        session()->flash('viewing_as', [
            'name' => $user->name,
            'role' => $user->roles->pluck('name')->implode(', ') ?: 'No role',
        ]);

        return $this->index(true);
    }

    private function adminDashboard()
    {
        // System Health Data (Calculated first to provide storage metrics)
        $storagePath = storage_path();
        $storageUsed = 'N/A';
        $storageTotal = 'N/A';
        
        if (function_exists('disk_free_space') && function_exists('disk_total_space')) {
            $diskTotal = disk_total_space($storagePath);
            $diskFree = disk_free_space($storagePath);
            
            if ($diskTotal !== false && $diskFree !== false) {
                $diskUsed = $diskTotal - $diskFree;
                $storageUsed = number_format($diskUsed / (1024 ** 3), 2);
                $storageTotal = number_format($diskTotal / (1024 ** 3), 2);
            }
        }

        // Ensure overdue loan statuses and fines are accurately synced before stats calculation
        try {
            Borrowing::syncOverdueStatuses();
            DB::table('fines')->where('fine_amount', '<', 0)->update(['fine_amount' => DB::raw('ABS(fine_amount)')]);
            DB::table('book_returns')->where('fine_amount', '<', 0)->update(['fine_amount' => DB::raw('ABS(fine_amount)')]);
        } catch (\Throwable $e) {
            // Silently continue
        }

        $stats = [
            'total_users' => User::count(),
            'total_documents' => Book::count() + ResearchPaper::count(),
            'total_research_papers' => ResearchPaper::count(),
            'total_departments' => DB::table('students')->select('department')
                ->union(DB::table('faculty')->select('department'))
                ->union(DB::table('research_papers')->select('department'))
                ->distinct()
                ->get()
                ->filter()
                ->count(),
            'total_downloads' => DB::table('paper_downloads')->count(),
            'active_users_today' => max(
                DB::table('activity_logs')->whereDate('created_at', Carbon::today())->distinct()->count('user_id'),
                1
            ),
            'pending_approvals' => User::where('approval_status', 'pending')->count(),
            'ai_chatbot_usage' => ChatbotLog::count(),
            'storage_used' => $storageUsed,
            'storage_total' => $storageTotal,

            // Keep existing metrics for general reference
            'total_books' => Book::count(),
            'active_members' => User::whereHas('roles', function ($q) {
                $q->whereIn('name', ['student', 'faculty']);
            })->count(),
            'issued_today' => Borrowing::whereDate('issue_date', Carbon::today())->count(),
            'overdue_books' => Borrowing::overdue()->count(),
            'total_students' => Student::count(),
            'total_faculty' => Faculty::count(),
            'total_papers' => ResearchPaper::count(),
            'returns_today' => BookReturn::whereDate('return_date', Carbon::today())->count(),
            'total_fines' => abs((float) (Fine::sum('fine_amount') ?? 0)),
            'chatbot_queries' => ChatbotLog::count(),
        ];

        $driver = DB::getDriverName();
        $monthRaw = $driver === 'sqlite' 
            ? "strftime('%Y-%m', created_at) as month" 
            : "DATE_FORMAT(created_at, '%Y-%m') as month";

        // Chart Data 1: Monthly Upload Trends (Books vs Research Papers)
        $bookUploads = Book::select(
            DB::raw('count(id) as count'), 
            DB::raw($monthRaw)
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        $returnMonthRaw = $driver === 'sqlite' 
            ? "strftime('%Y-%m', return_date) as month" 
            : "DATE_FORMAT(return_date, '%Y-%m') as month";

        $bookReturns = BookReturn::select(
            DB::raw('count(id) as count'), 
            DB::raw($returnMonthRaw)
        )
        ->where('return_date', '>=', Carbon::now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        // Chart Data 2: Most Accessed Documents (Top 5 Books and Top 5 Papers)
        $topBooks = Book::select('books.id', 'books.title', DB::raw('count(borrowings.id) as borrow_count'))
            ->join('book_copies', 'books.id', '=', 'book_copies.book_id')
            ->join('borrowings', 'book_copies.id', '=', 'borrowings.book_copy_id')
            ->groupBy('books.id', 'books.title')
            ->orderBy('borrow_count', 'desc')
            ->limit(5)
            ->get();

        $topPapers = ResearchPaper::select('id', 'title', DB::raw('(view_count + download_count) as access_count'))
            ->orderBy('access_count', 'desc')
            ->limit(5)
            ->get();

        // Chart Data 3: Department-wise Resources
        $departmentResources = ResearchPaper::select('department', DB::raw('count(id) as count'))
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->groupBy('department')
            ->orderBy('count', 'desc')
            ->get();

        // Chart Data 4: User Registration Trends
        $userRegistrationTrends = User::select(
            DB::raw('count(id) as count'),
            DB::raw($monthRaw)
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        // Chart Data 5: Search Analytics (Top 10 searches)
        $searchAnalytics = SearchHistory::select('query', DB::raw('count(id) as count'))
            ->groupBy('query')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Chart Data: Monthly Issue Trend (Last 12 Months)
        $issueMonthRaw = $driver === 'sqlite' 
            ? "strftime('%Y-%m', issue_date) as month" 
            : "DATE_FORMAT(issue_date, '%Y-%m') as month";

        $borrowTrends = Borrowing::select(
            DB::raw('count(id) as count'), 
            DB::raw($issueMonthRaw)
        )
        ->where('issue_date', '>=', Carbon::now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        // Chart Data: Books by Category (Doughnut)
        $booksByCategory = Book::select('categories.name', DB::raw('count(books.id) as count'))
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Member Activity Heatmap (Weekly)
        $dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $hourRange = range(0, 23);
        $weeklyActivity = [];
        
        for ($day = 1; $day <= 7; $day++) {
            $weeklyActivity[$day] = [];
            for ($hour = 0; $hour < 24; $hour++) {
                $startTime = Carbon::now()->startOfWeek()->addDays($day - 1)->setHour($hour)->setMinute(0);
                $endTime = $startTime->copy()->setHour($hour)->setMinute(59);
                
                $count = Borrowing::whereBetween('issue_date', [$startTime, $endTime])
                    ->orWhereBetween('issue_date', [$startTime, $endTime])
                    ->count();
                
                $weeklyActivity[$day][$hour] = $count;
            }
        }

        // Recent Transactions (Last 10)
        $recentTransactions = Borrowing::with(['bookCopy.book', 'user'])
            ->orderBy('issue_date', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($borrowing) {
                return [
                    'id' => $borrowing->id,
                    'book_title' => $borrowing->bookCopy->book->title ?? 'N/A',
                    'member_name' => $borrowing->user->name ?? 'N/A',
                    'issue_date' => \Carbon\Carbon::parse($borrowing->issue_date),
                    'due_date' => \Carbon\Carbon::parse($borrowing->due_date),
                    'status' => $borrowing->status,
                ];
            });

        $systemHealth = [
            'db_status' => 'Connected',
            'storage_used' => $storageUsed,
            'storage_total' => $storageTotal,
            'last_backup' => Cache::get('last_backup_time', 'Never'),
            'backup_status' => 'Pending',
            'last_sync' => now()->format('Y-m-d H:i:s'),
        ];

        // New Members (Recent 5)
        $newMembers = User::orderBy('created_at', 'desc')->limit(5)->get();

        // System Activity (5 items for display)
        $systemActivities = \App\Models\ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                $type = 'info';
                $icon = 'bi-info-circle';
                if (str_contains($log->action, 'create') || str_contains($log->action, 'approve') || str_contains($log->action, 'issue') || str_contains($log->action, 'return') || str_contains($log->action, 'import')) {
                    $type = 'success';
                    $icon = 'bi-check-lg';
                } elseif (str_contains($log->action, 'update') || str_contains($log->action, 'edit')) {
                    $type = 'warning';
                    $icon = 'bi-pencil';
                } elseif (str_contains($log->action, 'delete') || str_contains($log->action, 'reject') || str_contains($log->action, 'damage') || str_contains($log->action, 'lost')) {
                    $type = 'danger';
                    $icon = 'bi-x-lg';
                }

                $userName = $log->user ? $log->user->name : 'System';

                return [
                    'title' => ucwords(str_replace('_', ' ', $log->action)),
                    'subtitle' => $userName . ' - ' . \Illuminate\Support\Str::limit($log->details, 35),
                    'time' => $log->created_at->diffForHumans(null, false, true) . ' ago',
                    'type' => $type,
                    'icon' => $icon,
                ];
            });

        // Books Overview dynamically calculated from database
        $totalCopiesCount = \App\Models\BookCopy::count();
        if ($totalCopiesCount == 0) {
            $totalCopiesCount = Book::sum('total_copies') ?: Book::count();
        }

        $issuedCount = Borrowing::where('status', 'issued')->count();
        $reservedCount = Reservation::where('status', 'pending')->count();
        $lostDamagedCount = \App\Models\BookCopy::whereIn('status', ['lost', 'damaged', 'maintenance'])->count();
        
        $availableCount = \App\Models\BookCopy::where('status', 'available')->count();
        if ($availableCount == 0) {
            $availableCount = max(0, $totalCopiesCount - $issuedCount - $reservedCount - $lostDamagedCount);
        }

        $booksOverview = [
            'available' => $availableCount,
            'issued' => $issuedCount,
            'reserved' => $reservedCount,
            'lost_damaged' => $lostDamagedCount,
        ];

        // Overdue Books List (Top 5)
        $overdueBooksList = Borrowing::with(['bookCopy.book', 'user'])
            ->overdue()
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'stats', 
            'borrowTrends', 
            'booksByCategory', 
            'topBooks',
            'weeklyActivity',
            'dayNames',
            'hourRange',
            'recentTransactions',
            'systemHealth',
            'bookUploads',
            'bookReturns',
            'topPapers',
            'departmentResources',
            'userRegistrationTrends',
            'searchAnalytics',
            'newMembers',
            'systemActivities',
            'booksOverview',
            'overdueBooksList'
        ));
    }

    private function librarianDashboard()
    {
        Borrowing::syncOverdueStatuses();
        $stats = [
            'active_borrowings' => Borrowing::where('status', 'issued')->whereDate('due_date', '>=', Carbon::today())->count(),
            'overdue_books' => Borrowing::overdue()->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'total_fines_unpaid' => abs(Fine::where('paid_status', 'unpaid')->sum('fine_amount')),
        ];

        $recentBorrowings = Borrowing::with(['bookCopy.book', 'user'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $recentReservations = Reservation::with(['book', 'user'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $mostBorrowedBooks = Book::select('books.id', 'books.title', DB::raw('COUNT(borrowings.id) as borrow_count'))
            ->leftJoin('book_copies', 'books.id', '=', 'book_copies.book_id')
            ->leftJoin('borrowings', 'book_copies.id', '=', 'borrowings.book_copy_id')
            ->groupBy('books.id', 'books.title')
            ->orderByDesc('borrow_count')
            ->limit(10)
            ->get();

        try {
            \App\Support\AcademicProgramManager::ensureAllAcademicStructure();
        } catch (\Throwable $e) {
            // Silently continue if academic structure already initialized
        }

        // Books with lowest student & staff demand needing promotion
        try {
            $leastBorrowedBooks = Book::with(['author', 'program', 'category'])
                ->select('books.*')
                ->selectRaw('(SELECT COUNT(*) FROM borrowings JOIN book_copies ON borrowings.book_copy_id = book_copies.id WHERE book_copies.book_id = books.id) as borrow_count')
                ->selectRaw('(SELECT COUNT(*) FROM borrowings JOIN book_copies ON borrowings.book_copy_id = book_copies.id JOIN role_user ON borrowings.user_id = role_user.user_id JOIN roles ON role_user.role_id = roles.id WHERE book_copies.book_id = books.id AND roles.name = "student") as student_borrows')
                ->selectRaw('(SELECT COUNT(*) FROM borrowings JOIN book_copies ON borrowings.book_copy_id = book_copies.id JOIN role_user ON borrowings.user_id = role_user.user_id JOIN roles ON role_user.role_id = roles.id WHERE book_copies.book_id = books.id AND roles.name IN ("staff", "faculty")) as staff_borrows')
                ->where(function($q) {
                    $q->whereNull('books.status')->orWhere('books.status', '!=', 'archived');
                })
                ->orderBy('borrow_count', 'asc')
                ->orderByDesc('books.available_copies')
                ->limit(15)
                ->get();
        } catch (\Throwable $e) {
            $leastBorrowedBooks = Book::with(['author', 'program', 'category'])
                ->select('books.*', DB::raw('COUNT(borrowings.id) as borrow_count'), DB::raw('0 as student_borrows'), DB::raw('0 as staff_borrows'))
                ->leftJoin('book_copies', 'books.id', '=', 'book_copies.book_id')
                ->leftJoin('borrowings', 'book_copies.id', '=', 'borrowings.book_copy_id')
                ->groupBy('books.id')
                ->orderBy('borrow_count', 'asc')
                ->orderByDesc('books.available_copies')
                ->limit(15)
                ->get();
        }

        // Program-wise Available Books (Sum of available copies grouped by program)
        $booksByProgram = Book::select(
                DB::raw("COALESCE(programs.name, 'General / Other') as name"),
                DB::raw("SUM(CASE WHEN books.available_copies > 0 THEN books.available_copies ELSE 0 END) as count")
            )
            ->leftJoin('programs', 'books.program_id', '=', 'programs.id')
            ->where(function($q) {
                $q->whereNull('books.status')->orWhere('books.status', '!=', 'archived');
            })
            ->groupBy(DB::raw("COALESCE(programs.name, 'General / Other')"))
            ->having('count', '>', 0)
            ->orderBy('count', 'desc')
            ->get();

        // Fallback to count of books if available_copies sum is zero
        if ($booksByProgram->isEmpty()) {
            $booksByProgram = Book::select(
                    DB::raw("COALESCE(programs.name, 'General / Other') as name"),
                    DB::raw("COUNT(books.id) as count")
                )
                ->leftJoin('programs', 'books.program_id', '=', 'programs.id')
                ->groupBy(DB::raw("COALESCE(programs.name, 'General / Other')"))
                ->orderBy('count', 'desc')
                ->get();
        }

        $booksByCategory = $booksByProgram;

        return view('dashboard.librarian', compact(
            'stats',
            'recentBorrowings',
            'recentReservations',
            'mostBorrowedBooks',
            'leastBorrowedBooks',
            'booksByProgram',
            'booksByCategory'
        ));
    }

    private function staffDashboard($user, bool $preview = false)
    {
        Borrowing::syncOverdueStatuses();
        $borrowings = Borrowing::with(['bookCopy.book'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $activeLoans = $borrowings->where('status', 'issued')->filter(fn($b) => \Carbon\Carbon::parse($b->due_date)->gte(Carbon::today()));
        $overdueLoans = $borrowings->filter(fn($b) => $b->status === 'overdue' || (\Carbon\Carbon::parse($b->due_date)->lt(Carbon::today()) && $b->status !== 'returned'));
        $unpaidFines = abs(Fine::where('user_id', $user->id)->where('paid_status', 'unpaid')->sum('fine_amount'));

        // Fetch Books and Borrowing History for Hybrid engine
        $booksQuery = Book::with(['author', 'subject', 'category']);
        if (!$user->hasRole(['admin', 'librarian'])) {
            \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
        }
        $books = $booksQuery->get()->map(function($b) {
            return [
                'id' => $b->id,
                'title' => $b->title,
                'author' => $b->author->name,
                'subject' => $b->subject->name,
                'category' => $b->category->name,
                'keywords' => $b->keywords,
            ];
        })->toArray();

        $borrowHistory = Borrowing::with('bookCopy')->get()->map(function($b) {
            return [
                'user_id' => $b->user_id,
                'book_id' => $b->bookCopy ? $b->bookCopy->book_id : null,
            ];
        })->toArray();

        $recService = app(\App\Services\RecommendationService::class);
        $recommendedBooks = $recService->getRecommendedBooks($user);

        // Compute Reading Analytics (Pie chart data: subjects read)
        $readingAnalytics = Borrowing::select('subjects.name', DB::raw('count(borrowings.id) as count'))
            ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->join('subjects', 'books.subject_id', '=', 'subjects.id')
            ->where('borrowings.user_id', $user->id)
            ->groupBy('subjects.name')
            ->get();

        return view('dashboard.staff', compact(
            'activeLoans', 
            'overdueLoans', 
            'unpaidFines', 
            'borrowings', 
            'recommendedBooks', 
            'readingAnalytics'
        ));
    }

    private function userDashboard($user, bool $preview = false)
    {
        Borrowing::syncOverdueStatuses();
        $borrowings = Borrowing::with(['bookCopy.book'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $activeLoans = $borrowings->where('status', 'issued')->filter(fn($b) => \Carbon\Carbon::parse($b->due_date)->gte(Carbon::today()));
        $overdueLoans = $borrowings->filter(fn($b) => $b->status === 'overdue' || (\Carbon\Carbon::parse($b->due_date)->lt(Carbon::today()) && $b->status !== 'returned'));
        $unpaidFines = abs(Fine::where('user_id', $user->id)->where('paid_status', 'unpaid')->sum('fine_amount'));

        // Fetch Pending Assignments (Program specific for Civil Engineering students)
        $pendingAssignments = \App\Models\Assignment::whereDoesntHave('submissions', function($q) use ($user) {
            $q->where('student_id', $user->id);
        })
        ->where(function($q) use ($user) {
            if ($user->isCivilEngineeringStudent()) {
                \App\Support\AcademicProgramManager::ensureCivilEngineeringProgram();
                $q->whereHas('department', function($dq) {
                    $dq->where('name', 'like', '%civil%');
                })
                ->orWhereHas('course', function($cq) {
                    $cq->where('name', 'like', '%civil%')
                       ->orWhere('code', 'like', 'CE-%')
                       ->orWhereHas('program', fn($cpq) => $cpq->where('name', 'like', '%civil%'));
                })
                ->orWhere('title', 'like', '%civil%')
                ->orWhere('title', 'like', '%survey%');
            } elseif ($user->student) {
                $dept = \App\Models\Department::where('name', $user->student->department)->first();
                if ($dept) {
                    $q->where('department_id', $dept->id)->orWhereNull('department_id');
                } else {
                    $q->whereNull('department_id');
                }
            } else {
                $q->whereNull('department_id');
            }
        })
        ->where('due_date', '>=', now())
        ->orderBy('due_date', 'asc')
        ->limit(3)
        ->get();


        // Prepare context for Recommendations
        $interests = [];
        $dept = 'General';
        
        if ($user->student) {
            $interests = explode(',', $user->student->department);
            $dept = $user->student->department;
        } elseif ($user->faculty) {
            $interests = explode(',', $user->faculty->department);
            $dept = $user->faculty->department;
        }

        // Fetch Books, Research Papers and Borrowing History for Hybrid engine
        $booksQuery = Book::with(['author', 'subject', 'category']);
        if (!$user->hasRole(['admin', 'librarian'])) {
            \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
        }
        $books = $booksQuery->get()->map(function($b) {
            return [
                'id' => $b->id,
                'title' => $b->title,
                'author' => $b->author->name,
                'subject' => $b->subject->name,
                'category' => $b->category->name,
                'keywords' => $b->keywords,
            ];
        })->toArray();

        $borrowHistory = Borrowing::with('bookCopy')->get()->map(function($b) {
            return [
                'user_id' => $b->user_id,
                'book_id' => $b->bookCopy ? $b->bookCopy->book_id : null,
            ];
        })->toArray();

        // Fetch Personalized Recommendations (Curriculum, Semester, and Past History)
        $recService = app(\App\Services\RecommendationService::class);
        $recommendedBooks = $recService->getRecommendedBooks($user);
        $recommendedPapers = $recService->getRecommendedPapers($user);

        // Compute Reading Analytics (Pie chart data: subjects read)
        $readingAnalytics = Borrowing::select('subjects.name', DB::raw('count(borrowings.id) as count'))
            ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->join('subjects', 'books.subject_id', '=', 'subjects.id')
            ->where('borrowings.user_id', $user->id)
            ->groupBy('subjects.name')
            ->get();

        return view('dashboard.student', compact(
            'activeLoans', 
            'overdueLoans', 
            'unpaidFines', 
            'pendingAssignments',
            'borrowings', 
            'recommendedBooks', 
            'recommendedPapers',
            'readingAnalytics'
        ));
    }

    protected function checkAndSendDueReminders()
    {
        if (!Cache::add('due_reminders_checked_v1', true, 300)) {
            return;
        }

        try {
            $threeDaysFromNow = Carbon::today()->addDays(3)->toDateString();
            $today = Carbon::today()->toDateString();

            // Find all active borrowings due within 3 days (e.g. today + 3 days)
            $dueBorrowings = Borrowing::with(['bookCopy.book', 'user'])
                ->where('status', 'issued')
                ->whereDate('due_date', '<=', $threeDaysFromNow)
                ->whereDate('due_date', '>=', $today)
                ->get();

            foreach ($dueBorrowings as $borrowing) {
                if (!$borrowing->user_id || !$borrowing->bookCopy?->book) {
                    continue;
                }

                // Check if notification already sent for this borrowing today
                $alreadySent = DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $borrowing->user_id)
                    ->where('type', 'App\Notifications\BookDueReminderNotification')
                    ->whereDate('created_at', $today)
                    ->where('data', 'like', "%\"borrowing_id\":{$borrowing->id}%")
                    ->exists();

                if (!$alreadySent) {
                    $bookTitle = $borrowing->bookCopy->book->title;
                    $dueDateFormatted = Carbon::parse($borrowing->due_date)->format('M d, Y');
                    $daysRemaining = (int) Carbon::today()->diffInDays(Carbon::parse($borrowing->due_date), false);
                    
                    if ($daysRemaining == 3) {
                        $title = '⏰ Book Due in 3 Days Reminder';
                        $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due in 3 days on {$dueDateFormatted}. Please return or renew it in time.";
                    } elseif ($daysRemaining == 2) {
                        $title = '⏰ Book Due in 2 Days Reminder';
                        $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due in 2 days on {$dueDateFormatted}. Please return or renew it in time.";
                    } elseif ($daysRemaining == 1) {
                        $title = '⏰ Book Due Tomorrow Reminder';
                        $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due tomorrow on {$dueDateFormatted}. Please return or renew it in time.";
                    } else {
                        $title = '⏰ Book Due Today Reminder';
                        $message = "Urgent Reminder: Your borrowed book '{$bookTitle}' is due today ({$dueDateFormatted}). Please return or renew it today.";
                    }

                    $userPhone = $borrowing->user->phone ?? $borrowing->user->student->phone ?? $borrowing->user->faculty->phone ?? null;
                    $whatsappLink = \App\Services\WhatsAppService::generateLink($userPhone, $message);
                    $whatsappSent = \App\Services\WhatsAppService::send($userPhone, $message);

                    DB::table('notifications')->insert([
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => 'App\Notifications\BookDueReminderNotification',
                        'notifiable_type' => 'App\Models\User',
                        'notifiable_id' => $borrowing->user_id,
                        'data' => json_encode([
                            'title' => $title,
                            'message' => $message,
                            'book_title' => $bookTitle,
                            'due_date' => $borrowing->due_date,
                            'borrowing_id' => $borrowing->id,
                            'days_remaining' => $daysRemaining,
                            'user_phone' => $userPhone,
                            'whatsapp_link' => $whatsappLink,
                            'whatsapp_sent' => $whatsappSent,
                            'created_at' => now()->toDateTimeString(),
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Also check and send automatic notifications for OVERDUE books
            $overdueBorrowings = Borrowing::with(['bookCopy.book', 'user'])
                ->whereNotIn('status', ['returned', 'cancelled'])
                ->whereDate('due_date', '<', $today)
                ->get();

            foreach ($overdueBorrowings as $borrowing) {
                if (!$borrowing->user_id || !$borrowing->bookCopy?->book) {
                    continue;
                }

                $alreadySentToday = DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $borrowing->user_id)
                    ->where('type', 'App\Notifications\OverdueBookNotification')
                    ->whereDate('created_at', $today)
                    ->where('data', 'like', "%\"borrowing_id\":{$borrowing->id}%")
                    ->exists();

                if (!$alreadySentToday) {
                    $bookTitle = $borrowing->bookCopy->book->title;
                    $dueDateFormatted = Carbon::parse($borrowing->due_date)->format('M d, Y');
                    $daysOverdue = (int) Carbon::parse($borrowing->due_date)->startOfDay()->diffInDays(Carbon::today());

                    $title = "⚠️ OVERDUE BOOK ALERT: Immediate Return Required";
                    $message = "URGENT NOTICE: Your borrowed book '{$bookTitle}' was due on {$dueDateFormatted} and is now OVERDUE by {$daysOverdue} day(s). Fines are accumulating daily. Please return or renew it immediately.";

                    $userPhone = $borrowing->user->phone ?? $borrowing->user->student->phone ?? $borrowing->user->faculty->phone ?? null;
                    $whatsappLink = \App\Services\WhatsAppService::generateLink($userPhone, $message);
                    $whatsappSent = \App\Services\WhatsAppService::send($userPhone, $message);

                    DB::table('notifications')->insert([
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => 'App\Notifications\OverdueBookNotification',
                        'notifiable_type' => 'App\Models\User',
                        'notifiable_id' => $borrowing->user_id,
                        'data' => json_encode([
                            'title' => $title,
                            'message' => $message,
                            'book_title' => $bookTitle,
                            'due_date' => $borrowing->due_date,
                            'borrowing_id' => $borrowing->id,
                            'days_overdue' => $daysOverdue,
                            'user_phone' => $userPhone,
                            'whatsapp_link' => $whatsappLink,
                            'whatsapp_sent' => $whatsappSent,
                            'created_at' => now()->toDateTimeString(),
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Silently continue if tables missing or during migration
        }
    }

    /**
     * Fetch real-time dashboard data for AJAX polling
     */
    public function getRealtimeData(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if ($user->hasRole('admin')) {
            $totalCopiesCount = \App\Models\BookCopy::count();
            if ($totalCopiesCount == 0) {
                $totalCopiesCount = Book::sum('total_copies') ?: Book::count();
            }

            $issuedCount = Borrowing::where('status', 'issued')->count();
            $reservedCount = Reservation::where('status', 'pending')->count();
            $lostDamagedCount = \App\Models\BookCopy::whereIn('status', ['lost', 'damaged', 'maintenance'])->count();
            $availableCount = \App\Models\BookCopy::where('status', 'available')->count();
            if ($availableCount == 0) {
                $availableCount = max(0, $totalCopiesCount - $issuedCount - $reservedCount - $lostDamagedCount);
            }

            Borrowing::syncOverdueStatuses();
            $stats = [
                'total_users' => User::count(),
                'total_books' => Book::count(),
                'total_documents' => Book::count() + ResearchPaper::count(),
                'active_users_today' => max(
                    DB::table('activity_logs')->whereDate('created_at', Carbon::today())->distinct()->count('user_id'),
                    1
                ),
                'pending_approvals' => User::where('approval_status', 'pending')->count(),
                'issued_today' => Borrowing::whereDate('issue_date', Carbon::today())->count(),
                'overdue_books' => Borrowing::overdue()->count(),
                'returns_today' => BookReturn::whereDate('return_date', Carbon::today())->count(),
                'total_fines' => abs((float) (Fine::sum('fine_amount') ?? 0)),
            ];

            $recentTransactions = Borrowing::with(['bookCopy.book', 'user'])
                ->orderBy('issue_date', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($borrowing) {
                    return [
                        'id' => $borrowing->id,
                        'book_title' => $borrowing->bookCopy->book->title ?? 'N/A',
                        'member_name' => $borrowing->user->name ?? 'N/A',
                        'issue_date' => \Carbon\Carbon::parse($borrowing->issue_date)->format('d M Y'),
                        'due_date' => \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y'),
                        'status' => $borrowing->status,
                    ];
                });

            $systemActivities = \App\Models\ActivityLog::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($log) {
                    $type = 'info';
                    $icon = 'bi-info-circle';
                    if (str_contains($log->action, 'create') || str_contains($log->action, 'approve') || str_contains($log->action, 'issue') || str_contains($log->action, 'return') || str_contains($log->action, 'import')) {
                        $type = 'success';
                        $icon = 'bi-check-lg';
                    } elseif (str_contains($log->action, 'update') || str_contains($log->action, 'edit')) {
                        $type = 'warning';
                        $icon = 'bi-pencil';
                    } elseif (str_contains($log->action, 'delete') || str_contains($log->action, 'reject') || str_contains($log->action, 'damage') || str_contains($log->action, 'lost')) {
                        $type = 'danger';
                        $icon = 'bi-x-lg';
                    }

                    $userName = $log->user ? $log->user->name : 'System';

                    return [
                        'title' => ucwords(str_replace('_', ' ', $log->action)),
                        'subtitle' => $userName . ' - ' . \Illuminate\Support\Str::limit($log->details, 35),
                        'time' => $log->created_at->diffForHumans(null, false, true) . ' ago',
                        'type' => $type,
                        'icon' => $icon,
                    ];
                });

            $overdueBooksList = Borrowing::with(['bookCopy.book', 'user'])
                ->overdue()
                ->orderBy('due_date', 'asc')
                ->limit(5)
                ->get()
                ->map(function($overdue) {
                    $daysOverdue = (int) round(abs(\Carbon\Carbon::parse($overdue->due_date)->diffInDays(now())));
                    return [
                        'title' => \Illuminate\Support\Str::limit($overdue->bookCopy->book->title ?? 'Book', 25),
                        'member_id' => $overdue->user->member_id ?? 'MEM' . str_pad($overdue->user_id, 4, '0', STR_PAD_LEFT),
                        'days_overdue' => $daysOverdue,
                    ];
                });

            return response()->json([
                'timestamp' => now()->format('H:i:s'),
                'role' => 'admin',
                'stats' => $stats,
                'books_overview' => [
                    'available' => $availableCount,
                    'issued' => $issuedCount,
                    'reserved' => $reservedCount,
                    'lost_damaged' => $lostDamagedCount,
                ],
                'recent_transactions' => $recentTransactions,
                'system_activities' => $systemActivities,
                'overdue_books' => $overdueBooksList,
            ]);
        } elseif ($user->hasRole('librarian')) {
            Borrowing::syncOverdueStatuses();
            $stats = [
                'active_borrowings' => Borrowing::where('status', 'issued')->whereDate('due_date', '>=', Carbon::today())->count(),
                'overdue_books' => Borrowing::overdue()->count(),
                'pending_reservations' => Reservation::where('status', 'pending')->count(),
                'total_fines_unpaid' => abs(Fine::where('paid_status', 'unpaid')->sum('fine_amount')),
            ];

            return response()->json([
                'timestamp' => now()->format('H:i:s'),
                'role' => 'librarian',
                'stats' => $stats,
            ]);
        } else {
            Borrowing::syncOverdueStatuses();
            $borrowings = Borrowing::where('user_id', $user->id)->get();
            $stats = [
                'active_loans' => $borrowings->where('status', 'issued')->filter(fn($b) => \Carbon\Carbon::parse($b->due_date)->gte(Carbon::today()))->count(),
                'overdue_loans' => Borrowing::where('user_id', $user->id)->overdue()->count(),
                'unpaid_fines' => abs(Fine::where('user_id', $user->id)->where('paid_status', 'unpaid')->sum('fine_amount')),
            ];

            return response()->json([
                'timestamp' => now()->format('H:i:s'),
                'role' => 'user',
                'stats' => $stats,
            ]);
        }
    }
}
