@extends('layouts.app')
@section('title', 'Librarian Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card primary">
            <div class="card-body">
                <div class="stat-icon primary"><i class="bi bi-arrow-left-right"></i></div>
                <div class="stat-value">{{ $stats['active_borrowings'] }}</div>
                <div class="stat-label">Active Borrowings</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card danger">
            <div class="card-body">
                <div class="stat-icon danger"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-value">{{ $stats['overdue_books'] }}</div>
                <div class="stat-label">Overdue Books</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card warning">
            <div class="card-body">
                <div class="stat-icon warning"><i class="bi bi-bookmark-check"></i></div>
                <div class="stat-value">{{ $stats['pending_reservations'] }}</div>
                <div class="stat-label">Pending Reservations</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card accent">
            <div class="card-body">
                <div class="stat-icon accent"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value">Rs.{{ number_format($stats['total_fines_unpaid'], 0) }}</div>
                <div class="stat-label">Unpaid Fines</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 style="font-weight: 700; margin: 0;"><i class="bi bi-clock-history"></i> Recent Borrowings</h5>
                    <a href="{{ route('circulation.index') }}" class="btn-ghost" style="text-decoration:none; padding: 6px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); color: var(--text-secondary); font-size: 0.8rem;">View All</a>
                </div>
                <table class="table-modern" style="width:100%">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Borrower</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrowings as $borrow)
                        <tr>
                            <td style="max-width:160px;">
                                <div style="font-weight:600; font-size:0.83rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $borrow->bookCopy->book->title ?? 'N/A' }}
                                </div>
                            </td>
                            <td style="font-size:0.83rem;">{{ $borrow->user->name }}</td>
                            <td style="font-size:0.82rem; color: var(--text-muted);">{{ $borrow->due_date }}</td>
                            <td>
                                <span class="badge-status badge-{{ $borrow->status }}">{{ $borrow->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; color: var(--text-muted); padding: 24px;">No recent borrowings</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 style="font-weight: 700; margin: 0;"><i class="bi bi-bookmark-star"></i> Recent Reservations</h5>
                </div>
                <table class="table-modern" style="width:100%">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Patron</th>
                            <th>Expires</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $res)
                        <tr>
                            <td style="max-width:160px;">
                                <div style="font-weight:600; font-size:0.83rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $res->book->title ?? 'N/A' }}
                                </div>
                            </td>
                            <td style="font-size:0.83rem;">{{ $res->user->name }}</td>
                            <td style="font-size:0.82rem; color: var(--text-muted);">{{ $res->expiry_date }}</td>
                            <td>
                                <span class="badge-status badge-{{ $res->status }}">{{ $res->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; color: var(--text-muted); padding: 24px;">No pending reservations</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div style="margin-top: 24px;" class="animate-in">
    <div class="glass-card">
        <div class="card-body">
            <h5 style="font-weight: 700; margin-bottom: 16px;"><i class="bi bi-zap-fill" style="color: var(--accent);"></i> Quick Actions</h5>
            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('circulation.index') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                    <i class="bi bi-plus-circle"></i> Issue Book
                </a>
                <a href="{{ route('books.create') }}" class="btn-accent-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                    <i class="bi bi-journal-plus"></i> Add New Book
                </a>
                <a href="{{ route('research.create') }}" class="btn-ghost" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                    <i class="bi bi-file-earmark-plus"></i> Add Research Paper
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
