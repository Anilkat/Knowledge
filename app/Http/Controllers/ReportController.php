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

        $issues = Borrowing::whereBetween('issue_date', [$startDate, $endDate])
            ->with(['user', 'book', 'librarian'])
            ->latest('issue_date')
            ->paginate(20);

        // Active = no matching row in `returns` for this borrowing
        $activeIssuesSubquery = BookReturn::select('borrowing_id');
        $stats = [
            'total_issues' => Borrowing::whereBetween('issue_date', [$startDate, $endDate])->count(),
            'active_issues' => Borrowing::whereBetween('issue_date', [$startDate, $endDate])
                ->whereNotIn('id', $activeIssuesSubquery)
                ->count(),
            'returned' => BookReturn::whereBetween('return_date', [$startDate, $endDate])->count(),
        ];

        return view('admin.reports.issues', compact('issues', 'stats', 'startDate', 'endDate'));
    }

    /**
     * Overdue Report
     */
    public function overdue(Request $request)
    {
        // Overdue = past due_date and no return recorded yet
        $notReturnedIds = BookReturn::select('borrowing_id');
        $overdueQuery = fn () => Borrowing::whereNotIn('id', $notReturnedIds)
            ->where('due_date', '<', now());

        $overdueBooks = $overdueQuery()
            ->with(['user', 'book'])
            ->latest('due_date')
            ->paginate(20);

        $stats = [
            'total_overdue' => $overdueQuery()->count(),
            'total_fine_amount' => Fine::where('paid_status', 'unpaid')->sum('fine_amount'),
            'members_with_overdue' => $overdueQuery()
                ->distinct('user_id')
                ->count('user_id'),
        ];

        return view('admin.reports.overdue', compact('overdueBooks', 'stats'));
    }

    /**
     * Send manual overdue notification and WhatsApp alert for a specific borrowing
     */
    public function sendOverdueNotification(Request $request, Borrowing $borrowing)
    {
        $borrowing->load(['bookCopy.book', 'user']);

        if (!$borrowing->user_id || !$borrowing->bookCopy?->book) {
            return back()->with('error', 'Borrower or book details missing.');
        }

        $bookTitle = $borrowing->bookCopy->book->title;
        $dueDateFormatted = \Carbon\Carbon::parse($borrowing->due_date)->format('M d, Y');
        $daysOverdue = (int) \Carbon\Carbon::parse($borrowing->due_date)->startOfDay()->diffInDays(\Carbon\Carbon::today());

        $title = "⚠️ OVERDUE BOOK ALERT: Immediate Return Required";
        $message = "URGENT NOTICE: Your borrowed book '{$bookTitle}' was due on {$dueDateFormatted} and is now OVERDUE by {$daysOverdue} day(s). Fines are accumulating daily. Please return or renew it immediately.";

        $userPhone = $borrowing->user->phone ?? $borrowing->user->student->phone ?? $borrowing->user->faculty->phone ?? null;
        $whatsappLink = \App\Services\WhatsAppService::generateLink($userPhone, $message);
        $whatsappSent = \App\Services\WhatsAppService::send($userPhone, $message);

        \Illuminate\Support\Facades\DB::table('notifications')->insert([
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
                'sent_by' => \Illuminate\Support\Facades\Auth::id(),
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Overdue warning notification sent to {$borrowing->user->name}.");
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

        // Books -> book_copies -> borrowings (no direct books.borrowings FK)
        $popularBooks = Book::join('book_copies', 'books.id', '=', 'book_copies.book_id')
            ->join('borrowings', 'book_copies.id', '=', 'borrowings.book_copy_id')
            ->leftJoin('authors', 'books.author_id', '=', 'authors.id')
            ->where('borrowings.issue_date', '>=', $startDate)
            ->select('books.id', 'books.title', 'books.cover_image', 'authors.name as author', DB::raw('count(*) as borrow_count'))
            ->groupBy('books.id', 'books.title', 'books.cover_image', 'authors.name')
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
            ->where('borrowings.issue_date', '>=', $startDate)
            ->select('users.id', 'users.name', 'users.email', 'users.member_id', DB::raw('count(*) as activity_count'))
            ->groupBy('users.id', 'users.name', 'users.email', 'users.member_id')
            ->orderByDesc('activity_count')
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

        $books = $query->with('copies')
            ->paginate(20);

        $stats = [
            'total_titles' => Book::count(),
            'total_copies' => \App\Models\BookCopy::count(),
            'available_copies' => \App\Models\BookCopy::where('status', 'available')->count(),
            'borrowed_copies' => \App\Models\BookCopy::where('status', 'borrowed')->count(),
        ];

        return view('admin.reports.inventory', compact('books', 'category', 'status', 'stats'));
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
            $query->where('paid_status', $status);
        }

        $fines = $query->latest('created_at')->paginate(20);

        $stats = [
            'total_fines'  => abs(Fine::whereBetween('created_at', [$startDate, $endDate])->sum('fine_amount')),
            'paid_fines'   => abs(Fine::where('paid_status', 'paid')->whereBetween('created_at', [$startDate, $endDate])->sum('fine_amount')),
            'unpaid_fines' => abs(Fine::where('paid_status', 'unpaid')->whereBetween('created_at', [$startDate, $endDate])->sum('fine_amount')),
            'waived_fines' => abs(Fine::where('paid_status', 'waived')->whereBetween('created_at', [$startDate, $endDate])->sum('fine_amount')),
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
        $filename = "report_{$type}_" . now()->format('Y-m-d');

        $data = match ($type) {
            'overdue' => $this->exportOverdue(),
            'popular' => $this->exportPopular($request),
            'members' => $this->exportMembers($request),
            'fines'   => $this->exportFines($request),
            default   => $this->exportIssues($request),
        };

        if ($format === 'excel') {
            return $this->exportToExcel($data, $filename);
        }

        return $this->exportToCsv($data, $filename);
    }

    private function exportIssues(Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : now()->subMonth();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : now();

        return Borrowing::whereBetween('issue_date', [$startDate, $endDate])
            ->with(['user', 'book', 'librarian'])
            ->latest('issue_date')
            ->get()
            ->map(fn ($b) => [
                'Issue Date' => optional($b->issue_date)->format('Y-m-d'),
                'Member'     => $b->user?->name,
                'Book'       => $b->book?->title,
                'Librarian'  => $b->librarian?->name ?? 'System',
                'Due Date'   => optional($b->due_date)->format('Y-m-d'),
                'Status'     => $b->status,
            ]);
    }

    private function exportOverdue()
    {
        $notReturnedIds = BookReturn::select('borrowing_id');

        return Borrowing::whereNotIn('id', $notReturnedIds)
            ->where('due_date', '<', now())
            ->with(['user', 'book'])
            ->latest('due_date')
            ->get()
            ->map(fn ($b) => [
                'Member'    => $b->user?->name,
                'Book'      => $b->book?->title,
                'Due Date'  => optional($b->due_date)->format('Y-m-d'),
                'Days Overdue' => $b->due_date ? (int) round(abs($b->due_date->diffInDays(now()))) : 0,
            ]);
    }

    private function exportPopular(Request $request)
    {
        $period = $request->get('period', 'month');
        $days = match ($period) {
            'quarter' => 90,
            'year'    => 365,
            default   => 30,
        };
        $startDate = now()->subDays($days);

        return Book::join('book_copies', 'books.id', '=', 'book_copies.book_id')
            ->join('borrowings', 'book_copies.id', '=', 'borrowings.book_copy_id')
            ->leftJoin('authors', 'books.author_id', '=', 'authors.id')
            ->where('borrowings.issue_date', '>=', $startDate)
            ->select('books.title', 'authors.name as author', DB::raw('count(*) as borrow_count'))
            ->groupBy('books.id', 'books.title', 'authors.name')
            ->orderByDesc('borrow_count')
            ->limit(50)
            ->get()
            ->map(fn ($b) => [
                'Book'   => $b->title,
                'Author' => $b->author ?? '—',
                'Borrows' => $b->borrow_count,
            ]);
    }

    private function exportMembers(Request $request)
    {
        $period = $request->get('period', 'month');
        $days = match ($period) {
            'quarter' => 90,
            'year'    => 365,
            default   => 30,
        };
        $startDate = now()->subDays($days);

        return User::join('borrowings', 'users.id', '=', 'borrowings.user_id')
            ->where('borrowings.issue_date', '>=', $startDate)
            ->select('users.name', 'users.email', DB::raw('count(*) as activity_count'))
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('activity_count')
            ->limit(50)
            ->get()
            ->map(fn ($u) => [
                'Member'  => $u->name,
                'Email'   => $u->email,
                'Activity' => $u->activity_count,
            ]);
    }

    private function exportFines(Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : now()->subMonths(3);
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : now();

        return Fine::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest('created_at')
            ->get()
            ->map(fn ($f) => [
                'Member'     => $f->user?->name,
                'Amount'     => $f->fine_amount,
                'Status'     => $f->paid_status,
                'Created'    => optional($f->created_at)->format('Y-m-d'),
            ]);
    }

    private function exportToCsv($data, $filename)
    {
        $csv = fopen('php://memory', 'r+');

        if ($data->isNotEmpty()) {
            fputcsv($csv, array_keys($data->first()));
            foreach ($data as $row) {
                fputcsv($csv, array_values($row));
            }
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    private function exportToExcel($data, $filename)
    {
        return $this->exportToCsv($data, $filename);
    }
}
