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

        $query = SystemLog::query();

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        if ($status) {
            $query->where('action', $status);
        }

        if ($librarian) {
            $query->where('user_id', $librarian);
        }

        $transactions = $query->with('user')
            ->latest('created_at')
            ->paginate(50);

        // Get stats
        $stats = [
            'today_transactions' => SystemLog::whereDate('created_at', today())->count(),
            'total_issues' => SystemLog::where('action', 'book_issued')->count(),
            'total_returns' => SystemLog::where('action', 'book_returned')->count(),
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
        
        $transactions = SystemLog::with('user')
            ->latest('created_at')
            ->limit($limit)
            ->get();

        return response()->json($transactions);
    }
}
