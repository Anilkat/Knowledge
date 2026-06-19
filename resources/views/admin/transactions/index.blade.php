@extends('layouts.admin')

@section('page-title', 'Transaction Monitor')

@section('content')
<div class="content-card">
    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-arrow-left-right" style="font-size: 24px; color: var(--primary);"></i>
                <div class="stat-value">{{ $stats['today_transactions'] }}</div>
                <div class="stat-label">Today</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-arrow-down" style="font-size: 24px; color: #22c55e;"></i>
                <div class="stat-value">{{ $stats['total_issues'] }}</div>
                <div class="stat-label">Total Issues</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-arrow-up" style="font-size: 24px; color: #3b82f6;"></i>
                <div class="stat-value">{{ $stats['total_returns'] }}</div>
                <div class="stat-label">Total Returns</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div style="background: var(--glass); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control form-control-sm">
                    <option value="">All Statuses</option>
                    <option value="book_issued" {{ request('status') === 'book_issued' ? 'selected' : '' }}>Issue</option>
                    <option value="book_returned" {{ request('status') === 'book_returned' ? 'selected' : '' }}>Return</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="librarian" class="form-control form-control-sm" placeholder="Librarian...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Transactions List -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>User</th>
                    <th>Item</th>
                    <th>IP Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                <tr>
                    <td>
                        {{ $transaction->created_at->format('M d H:i') }}
                    </td>
                    <td>
                        @if (strpos($transaction->action, 'issue') !== false)
                            <span class="badge" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">Issue</span>
                        @else
                            <span class="badge" style="background: rgba(59, 130, 246, 0.2); color: #3b82f6;">Return</span>
                        @endif
                    </td>
                    <td>
                        {{ $transaction->user?->name ?? 'System' }}
                    </td>
                    <td>
                        <small style="color: #a0a0a0;">{{ $transaction->action }}</small>
                    </td>
                    <td>
                        <code style="font-size: 0.85rem;">{{ $transaction->ip_address }}</code>
                    </td>
                    <td>
                        <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4" style="color: #7a7a7a;">
                        No transactions found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>

@endsection
