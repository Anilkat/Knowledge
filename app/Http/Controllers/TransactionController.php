<?php

namespace App\Http\Controllers;

use App\Models\SystemLog;
use App\Models\Borrowing;
use App\Models\BookReturn;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display transaction feed
     */
    public function index(Request $request)
    {
        $date = $request->get('date');
        $status = $request->get('status');
        $librarian = $request->get('librarian');

        // Automatically synchronize borrowings to system logs so all issued books appear
        $this->syncBorrowingsToSystemLogs();

        $query = SystemLog::query();

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        if ($status) {
            $query->where(function($q) use ($status) {
                $q->where('action', $status)
                  ->orWhere('action', 'like', "%{$status}%");
            });
        }

        if ($librarian) {
            $query->where('user_id', $librarian);
        }

        $transactions = $query->with('user')
            ->latest('created_at')
            ->paginate(50);

        // Calculate accurate statistics
        $stats = [
            'today_transactions' => SystemLog::whereDate('created_at', today())->count(),
            'total_issues' => max(
                SystemLog::whereIn('action', ['book_issued', 'issue_book'])->count(),
                Borrowing::count()
            ),
            'total_returns' => max(
                SystemLog::whereIn('action', ['book_returned', 'return_book'])->count(),
                Borrowing::where('status', 'returned')->count()
            ),
        ];

        return view('admin.transactions.index', compact('transactions', 'stats'));
    }

    /**
     * Show transaction detail
     */
    public function show(SystemLog $transaction)
    {
        $transaction->load('user');
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Get real-time transactions (API)
     */
    public function realtime(Request $request)
    {
        $limit = $request->get('limit', 20);

        $this->syncBorrowingsToSystemLogs();
        
        $transactions = SystemLog::with('user')
            ->latest('created_at')
            ->limit($limit)
            ->get();

        return response()->json($transactions);
    }

    /**
     * Sync existing Borrowing records to SystemLog so all issued/returned books appear
     */
    private function syncBorrowingsToSystemLogs(): void
    {
        try {
            $borrowings = Borrowing::with(['bookCopy.book', 'user'])->get();

            foreach ($borrowings as $b) {
                $issueExists = SystemLog::where('model_type', Borrowing::class)
                    ->where('model_id', $b->id)
                    ->whereIn('action', ['book_issued', 'issue_book'])
                    ->exists();

                if (!$issueExists) {
                    SystemLog::create([
                        'action' => 'book_issued',
                        'user_id' => $b->issued_by ?: ($b->user_id ?: 1),
                        'model_type' => Borrowing::class,
                        'model_id' => $b->id,
                        'changes' => [
                            'book_title' => $b->bookCopy->book->title ?? 'Library Book',
                            'copy_code' => $b->bookCopy->copy_code ?? 'N/A',
                            'borrower_name' => $b->user->name ?? 'User #' . $b->user_id,
                            'borrower_id' => $b->user_id,
                            'due_date' => $b->due_date,
                            'status' => $b->status
                        ],
                        'ip_address' => '127.0.0.1',
                        'created_at' => $b->created_at ?: now(),
                        'updated_at' => $b->created_at ?: now(),
                    ]);
                }

                if ($b->status === 'returned') {
                    $returnExists = SystemLog::where('model_type', Borrowing::class)
                        ->where('model_id', $b->id)
                        ->whereIn('action', ['book_returned', 'return_book'])
                        ->exists();

                    if (!$returnExists) {
                        SystemLog::create([
                            'action' => 'book_returned',
                            'user_id' => $b->issued_by ?: ($b->user_id ?: 1),
                            'model_type' => Borrowing::class,
                            'model_id' => $b->id,
                            'changes' => [
                                'book_title' => $b->bookCopy->book->title ?? 'Library Book',
                                'borrower_name' => $b->user->name ?? 'User #' . $b->user_id,
                                'status' => 'returned'
                            ],
                            'ip_address' => '127.0.0.1',
                            'created_at' => $b->updated_at ?: now(),
                            'updated_at' => $b->updated_at ?: now(),
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silence sync errors
        }
    }
}
