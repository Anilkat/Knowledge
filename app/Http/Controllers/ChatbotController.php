<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\ResearchPaper;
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
        $message = $request->input('message');
        $sessionId = $request->input('session_id', Str::uuid()->toString());

        // 1. Get NLP response from FastAPI
        $nlpResponse = $this->aiService->queryChatbot($message, $userId);

        $intent = $nlpResponse['intent'] ?? 'unknown';
        $action = $nlpResponse['action'] ?? null;
        $entity = $nlpResponse['entity'] ?? null;
        $botReply = $nlpResponse['response'] ?? 'I could not process your request.';
        $language = $nlpResponse['language'] ?? 'en';

        // 2. Execute database actions based on intent
        $contextData = null;

        if ($action === 'search_location' && $entity) {
            $books = Book::with('location')
                ->where('title', 'like', "%{$entity}%")
                ->orWhere('keywords', 'like', "%{$entity}%")
                ->take(3)
                ->get();

            if ($books->isNotEmpty()) {
                $locations = $books->map(function ($b) {
                    $loc = $b->location;
                    return "📚 \"{$b->title}\" → {$loc->shelf}, {$loc->rack}" . ($loc->section ? " ({$loc->section})" : '');
                })->join("\n");

                $botReply = $language === 'ne'
                    ? "मैले निम्न पुस्तकहरू फेला पारें:\n{$locations}"
                    : "I found the following books:\n{$locations}";
            } else {
                $botReply = $language === 'ne'
                    ? "माफ गर्नुहोस्, मैले '{$entity}' भन्ने किताब फेला पार्न सकिन।"
                    : "Sorry, I couldn't find any books matching '{$entity}'.";
            }
            $contextData = $books->toArray();
        }

        if ($action === 'list_books') {
            $query = Book::with(['author', 'category']);
            if ($entity) {
                $query->where('title', 'like', "%{$entity}%")
                    ->orWhere('keywords', 'like', "%{$entity}%")
                    ->orWhereHas('subject', fn($q) => $q->where('name', 'like', "%{$entity}%"));
            }
            $books = $query->where('available_copies', '>', 0)->take(5)->get();

            if ($books->isNotEmpty()) {
                $list = $books->map(fn($b) => "📖 \"{$b->title}\" by {$b->author->name} ({$b->available_copies} available)")->join("\n");
                $botReply = $language === 'ne'
                    ? "उपलब्ध किताबहरू:\n{$list}"
                    : "Available books:\n{$list}";
            } else {
                $botReply = $language === 'ne'
                    ? "हाल कुनै मिल्ने किताबहरू उपलब्ध छैनन्।"
                    : "No matching books are currently available.";
            }
        }

        if ($action === 'due_books' && $userId) {
            $dues = Borrowing::with('bookCopy.book')
                ->where('user_id', $userId)
                ->whereIn('status', ['issued', 'overdue'])
                ->get();

            if ($dues->isNotEmpty()) {
                $list = $dues->map(function ($b) {
                    $status = $b->status === 'overdue' ? '⚠️ OVERDUE' : '📅';
                    return "{$status} \"{$b->bookCopy->book->title}\" — Due: {$b->due_date}";
                })->join("\n");

                $botReply = $language === 'ne'
                    ? "तपाईंको बुझाउन बाँकी किताबहरू:\n{$list}"
                    : "Your borrowed books:\n{$list}";
            } else {
                $botReply = $language === 'ne'
                    ? "तपाईंसँग हाल कुनै सापटी किताबहरू छैनन्।"
                    : "You currently have no active borrowings.";
            }
        }

        if ($action === 'fine_inquiry' && $userId) {
            $unpaidFines = Fine::where('user_id', $userId)
                ->where('paid_status', 'unpaid')
                ->get();

            $total = $unpaidFines->sum('fine_amount');

            if ($total > 0) {
                $botReply = $language === 'ne'
                    ? "तपाईंको बाँकी जरिवाना: रु.{$total} ({$unpaidFines->count()} बाँकी जरिवाना(हरू))।"
                    : "Your outstanding fines total: Rs.{$total} ({$unpaidFines->count()} unpaid fine(s)).";
            } else {
                $botReply = $language === 'ne'
                    ? "तपाईंसँग कुनै बाँकी जरिवाना छैन। राम्रो काम!"
                    : "You have no outstanding fines. Great job!";
            }
        }

        if ($action === 'recommend_papers' || $action === 'latest_papers') {
            $query = ResearchPaper::query();
            if ($entity) {
                $query->where('title', 'like', "%{$entity}%")
                    ->orWhere('keywords', 'like', "%{$entity}%")
                    ->orWhere('abstract', 'like', "%{$entity}%");
            }
            if ($action === 'latest_papers') {
                $query->orderBy('publication_year', 'desc');
            }
            $papers = $query->take(5)->get();

            if ($papers->isNotEmpty()) {
                $list = $papers->map(fn($p) => "📄 \"{$p->title}\" ({$p->publication_year}) — {$p->authors}")->join("\n");
                $botReply = $language === 'ne'
                    ? "यहाँ सिफारिस गरिएका अनुसन्धान पत्रहरू छन्:\n{$list}"
                    : "Here are recommended research papers:\n{$list}";
            } else {
                $botReply = $language === 'ne'
                    ? "माफ गर्नुहोस्, मैले मिल्ने अनुसन्धान पत्रहरू फेला पार्न सकिन।"
                    : "Sorry, I couldn't find matching research papers.";
            }
        }

        // 3. Save chat log
        ChatbotLog::create([
            'user_id' => $userId,
            'query' => $message,
            'response' => $botReply,
            'intent' => $intent,
            'confidence' => $nlpResponse['confidence'] ?? null,
            'language' => $language,
            'session_id' => $sessionId,
        ]);

        return response()->json([
            'success' => true,
            'reply' => $botReply,
            'intent' => $intent,
            'language' => $language,
            'session_id' => $sessionId,
        ]);
    }
}
