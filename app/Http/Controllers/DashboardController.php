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

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('librarian')) {
            return $this->librarianDashboard();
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
            'overdue_books' => Borrowing::where('status', 'overdue')->count(),
            'total_students' => Student::count(),
            'total_faculty' => Faculty::count(),
            'total_papers' => ResearchPaper::count(),
            'returns_today' => BookReturn::whereDate('return_date', Carbon::today())->count(),
            'total_fines' => Fine::sum('fine_amount') ?? 0,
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
            'searchAnalytics'
        ));
    }

    private function librarianDashboard()
    {
        $stats = [
            'active_borrowings' => Borrowing::where('status', 'issued')->count(),
            'overdue_books' => Borrowing::where('status', 'overdue')->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'total_fines_unpaid' => Fine::where('paid_status', 'unpaid')->sum('fine_amount'),
        ];

        $recentBorrowings = Borrowing::with(['bookCopy.book', 'user'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $recentReservations = Reservation::with(['book', 'user'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.librarian', compact('stats', 'recentBorrowings', 'recentReservations'));
    }

    private function userDashboard($user, bool $preview = false)
    {
        $borrowings = Borrowing::with(['bookCopy.book'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $activeLoans = $borrowings->where('status', 'issued');
        $overdueLoans = $borrowings->where('status', 'overdue');
        $unpaidFines = Fine::where('user_id', $user->id)->where('paid_status', 'unpaid')->sum('fine_amount');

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
        $books = Book::with(['author', 'subject', 'category'])->get()->map(function($b) {
            return [
                'id' => $b->id,
                'title' => $b->title,
                'author' => $b->author->name,
                'subject' => $b->subject->name,
                'category' => $b->category->name,
                'keywords' => $b->keywords,
            ];
        })->toArray();

        $borrowHistory = Borrowing::all()->map(function($b) {
            return [
                'user_id' => $b->user_id,
                'book_id' => $b->bookCopy->book_id,
            ];
        })->toArray();

        // Dispatch async job for book recommendations (skip during admin preview to avoid queue side-effects)
        if (!$preview) {
            GenerateBookRecommendations::dispatch($user->id, $interests, $books, $borrowHistory);
        }
        $recommendedBooks = Cache::get("recommendations:books:{$user->id}", []);

        // Fetch Research Papers recommendations
        $papers = ResearchPaper::all()->map(function($p) {
            return [
                'id' => $p->id,
                'title' => $p->title,
                'abstract' => $p->abstract,
                'keywords' => $p->keywords,
                'authors' => $p->authors,
                'department' => $p->department,
            ];
        })->toArray();

        // Get downloads logs
        $downloads = DB::table('paper_downloads')->get()->map(function($d) {
            return [
                'user_id' => $d->user_id,
                'research_paper_id' => $d->research_paper_id,
            ];
        })->toArray();

        // Dispatch async job for paper recommendations (skip during admin preview)
        if (!$preview) {
            GeneratePaperRecommendations::dispatch($user->id, $dept, $papers, $downloads);
        }
        $recommendedPapers = Cache::get("recommendations:papers:{$user->id}", []);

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
            'borrowings', 
            'recommendedBooks', 
            'recommendedPapers',
            'readingAnalytics'
        ));
    }
}
