<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BookReturn;
use App\Models\Fine;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Issue Report
     */
    public function issues(Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : now()->subMonths(1);
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : now();

        $issues = Borrowing::whereBetween('borrow_date', [$startDate, $endDate])
            ->with(['user', 'book', 'librarian'])
            ->latest('borrow_date')
            ->paginate(20);

        $stats = [
            'total_issues' => Borrowing::whereBetween('borrow_date', [$startDate, $endDate])->count(),
            'active_issues' => Borrowing::whereBetween('borrow_date', [$startDate, $endDate])
                ->whereNull('return_date')->count(),
            'returned' => BookReturn::whereBetween('return_date', [$startDate, $endDate])->count(),
        ];

        return view('admin.reports.issues', compact('issues', 'stats', 'startDate', 'endDate'));
    }

    /**
     * Overdue Report
     */
    public function overdue(Request $request)
    {
        $overdueBooks = Borrowing::whereNull('return_date')
            ->where('due_date', '<', now())
            ->with(['user', 'book'])
            ->latest('due_date')
            ->paginate(20);

        $stats = [
            'total_overdue' => $overdueBooks->total(),
            'total_fine_amount' => Fine::where('status', 'unpaid')->sum('amount'),
            'members_with_overdue' => Borrowing::whereNull('return_date')
                ->where('due_date', '<', now())
                ->distinct('user_id')
                ->count('user_id'),
        ];

        return view('admin.reports.overdue', compact('overdueBooks', 'stats'));
    }

    /**
     * Popular Books Report
     */
    public function popular(Request $request)
    {
        $period = $request->get('period', 'month'); // month, quarter, year
        $days = match($period) {
            'quarter' => 90,
            'year' => 365,
            default => 30,
        };

        $startDate = now()->subDays($days);

        $popularBooks = Book::join('borrowings', 'books.id', '=', 'borrowings.book_id')
            ->where('borrowings.borrow_date', '>=', $startDate)
            ->select('books.id', 'books.title', 'books.author', DB::raw('count(*) as borrow_count'))
            ->groupBy('books.id', 'books.title', 'books.author')
            ->orderByDesc('borrow_count')
            ->limit(20)
            ->get();

        return view('admin.reports.popular', compact('popularBooks', 'period'));
    }

    /**
     * Member Activity Report
     */
    public function members(Request $request)
    {
        $period = $request->get('period', 'month');
        $days = match($period) {
            'quarter' => 90,
            'year' => 365,
            default => 30,
        };

        $startDate = now()->subDays($days);

        $activeMembers = User::join('borrowings', 'users.id', '=', 'borrowings.user_id')
            ->where('borrowings.borrow_date', '>=', $startDate)
            ->select('users.id', 'users.name', 'users.email', DB::raw('count(*) as activity_count'))
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('activity_count')
            ->limit(20)
            ->paginate(20);

        return view('admin.reports.members', compact('activeMembers', 'period'));
    }

    /**
     * Inventory Report
     */
    public function inventory(Request $request)
    {
        $category = $request->get('category');
        $status = $request->get('status', 'all'); // all, available, borrowed

        $query = Book::query();

        if ($category) {
            $query->where('category_id', $category);
        }

        $books = $query->with('bookCopies')
            ->paginate(20);

        return view('admin.reports.inventory', compact('books', 'category', 'status'));
    }

    /**
     * Fines Report
     */
    public function fines(Request $request)
    {
        $status = $request->get('status', 'all'); // all, paid, unpaid, waived
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : now()->subMonths(3);
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : now();

        $query = Fine::with('user')
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $fines = $query->latest('created_at')->paginate(20);

        $stats = [
            'total_fines' => Fine::whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
            'paid_fines' => Fine::where('status', 'paid')->whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
            'unpaid_fines' => Fine::where('status', 'unpaid')->whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
            'waived_fines' => Fine::where('status', 'waived')->whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
        ];

        return view('admin.reports.fines', compact('fines', 'stats', 'status', 'startDate', 'endDate'));
    }

    /**
     * Export report
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'issues');
        $format = $request->get('format', 'csv');

        // Implement export based on type and format
        // For now, return CSV
        return response()->csv([], 'report.' . $format);
    }
}
