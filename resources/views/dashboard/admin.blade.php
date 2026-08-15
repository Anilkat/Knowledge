@extends('layouts.app')
@section('title', 'Admin Overview')

@section('content')

<style>
    /* Modern Dashboard Styling */
    .hero-banner {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(6, 214, 160, 0.08) 50%, rgba(245, 158, 11, 0.06) 100%);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(16px);
        box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.1);
    }
    .hero-banner::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .stat-card-modern {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 18px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .stat-card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px -6px rgba(99, 102, 241, 0.12);
        border-color: rgba(99, 102, 241, 0.3);
    }
    .stat-card-modern::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: transparent;
        transition: all 0.3s;
    }
    .stat-card-modern.blue::before { background: linear-gradient(90deg, #4f46e5, #818cf8); }
    .stat-card-modern.green::before { background: linear-gradient(90deg, #10b981, #34d399); }
    .stat-card-modern.yellow::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .stat-card-modern.red::before { background: linear-gradient(90deg, #ef4444, #f87171); }

    .stat-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        transition: transform 0.2s;
    }
    .stat-card-modern:hover .stat-icon-box {
        transform: scale(1.08);
    }
    .box-blue { background: rgba(99, 102, 241, 0.12); color: #4f46e5; }
    .box-green { background: rgba(16, 185, 129, 0.12); color: #10b981; }
    .box-yellow { background: rgba(245, 158, 11, 0.12); color: #d97706; }
    .box-red { background: rgba(239, 68, 68, 0.12); color: #dc2626; }

    .stat-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: var(--text-secondary, #64748b);
        margin-bottom: 4px;
    }
    .stat-number {
        font-size: 1.95rem;
        font-weight: 800;
        color: var(--text-primary, #1e293b);
        line-height: 1.1;
        letter-spacing: -0.5px;
    }

    .quick-action-btn {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 14px;
        padding: 12px 18px;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--text-primary, #1e293b);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    }
    .quick-action-btn:hover {
        background: #4f46e5;
        color: #ffffff !important;
        border-color: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseAnimation 2s infinite;
    }
    @keyframes pulseAnimation {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .table-modern-clean {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern-clean th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted, #64748b);
        padding: 12px 16px;
        background: rgba(241, 245, 249, 0.5);
        border-bottom: 1px solid var(--border-subtle, #f1f5f9);
    }
    .table-modern-clean td {
        padding: 14px 16px;
        font-size: 0.85rem;
        color: var(--text-primary, #1e293b);
        border-bottom: 1px solid var(--border-subtle, #f1f5f9);
        vertical-align: middle;
    }
    .table-modern-clean tr:hover td {
        background: rgba(99, 102, 241, 0.02);
    }
    .table-modern-clean tr:last-child td {
        border-bottom: none;
    }
</style>

<!-- Hero Header & Welcome Banner -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="hero-banner p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        @php
                            $hour = now()->hour;
                            $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
                        @endphp
                        <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                            <i class="bi bi-shield-check me-1"></i>Administrator Workspace
                        </span>
                        <span class="badge bg-success-subtle text-success border rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1.5" style="font-size: 0.72rem;">
                            <span class="pulse-dot" style="background: #10b981;"></span> System Active
                        </span>
                    </div>
                    <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">{{ $greeting }}, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-secondary mb-0 small">
                        Here is the real-time library operations intelligence, active borrowings, and resource status.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <a href="{{ route('books.index') }}" class="quick-action-btn">
                        <i class="bi bi-upc-scan text-primary"></i> Scan &amp; Search
                    </a>
                    <a href="{{ route('circulation.index') }}" class="quick-action-btn">
                        <i class="bi bi-arrow-left-right text-success"></i> Circulation Console
                    </a>
                    <a href="{{ route('books.create') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-radius:14px; padding: 12px 20px;">
                        <i class="bi bi-plus-circle"></i> Add New Book
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Stats KPI Row -->
<div class="row g-3 mb-4">
    <!-- Total Books -->
    <div class="col-xl-3 col-md-6 animate-in">
        <div class="stat-card-modern blue">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Catalog Titles</div>
                    <div class="stat-number" id="stat-total-books">{{ number_format($stats['total_books']) }}</div>
                </div>
                <div class="stat-icon-box box-blue">
                    <i class="bi bi-journal-richtext"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Available Copies: <strong class="text-dark">{{ number_format($booksOverview['available']) }}</strong></span>
                <a href="{{ route('books.index') }}" class="small fw-semibold text-primary text-decoration-none">
                    View Catalog <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Total Members -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.05s;">
        <div class="stat-card-modern green">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Active Members</div>
                    <div class="stat-number" id="stat-total-members">{{ number_format($stats['total_users']) }}</div>
                </div>
                <div class="stat-icon-box box-green">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                @if($stats['pending_approvals'] > 0)
                    <span class="badge bg-warning-subtle text-warning border" style="font-size: 0.72rem;">
                        <i class="bi bi-clock-history me-1"></i>{{ $stats['pending_approvals'] }} Pending
                    </span>
                @else
                    <span class="text-secondary small">Active Today: <strong class="text-success">{{ $stats['active_users_today'] }}</strong></span>
                @endif
                <a href="{{ route('admin.users.index') }}" class="small fw-semibold text-success text-decoration-none">
                    Manage Users <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Books Issued -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.1s;">
        <div class="stat-card-modern yellow">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Circulation Active</div>
                    <div class="stat-number" id="stat-books-issued">{{ number_format($booksOverview['issued']) }}</div>
                </div>
                <div class="stat-icon-box box-yellow">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Issued Today: <strong class="text-dark">{{ $stats['issued_today'] }}</strong></span>
                <a href="{{ route('circulation.index') }}" class="small fw-semibold text-warning text-dark text-decoration-none">
                    Circulation <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.15s;">
        <div class="stat-card-modern red">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Overdue Alerts</div>
                    <div class="stat-number text-danger" id="stat-overdue-books">{{ number_format($stats['overdue_books']) }}</div>
                </div>
                <div class="stat-icon-box box-red">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Total Fines: <strong class="text-danger">Rs.{{ number_format($stats['total_fines'], 0) }}</strong></span>
                <a href="{{ route('admin.reports.overdue') }}" class="small fw-semibold text-danger text-decoration-none">
                    Overdue List <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Books Distribution Overview & Recent Issued Transactions -->
<div class="row g-4 mb-4">
    <!-- Books Overview Chart -->
    <div class="col-xl-4 col-lg-5 animate-in">
        <div class="glass-card h-100 p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pie-chart-fill text-primary"></i> Inventory Distribution
                    </h6>
                    <span class="badge bg-light text-secondary border font-monospace small">Real-Time</span>
                </div>
                
                <div class="d-flex justify-content-center my-3" style="position: relative; height: 190px;">
                    <canvas id="booksOverviewChart"></canvas>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                        <div style="font-size: 1.45rem; font-weight: 800; color: #1e293b; line-height: 1.1;">{{ number_format($stats['total_books']) }}</div>
                        <div style="font-size: 0.68rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Titles</div>
                    </div>
                </div>
            </div>

            @php
                $total = array_sum($booksOverview);
                $pct = function($val) use ($total) { return $total > 0 ? round(($val/$total)*100, 1) : 0; };
            @endphp
            <div class="d-flex flex-column gap-2 pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.8) !important;">
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="d-flex align-items-center gap-2 text-secondary">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #4f46e5;"></span> Available Copies
                    </span>
                    <strong class="text-dark">{{ number_format($booksOverview['available']) }} <span class="text-muted fw-normal">({{ $pct($booksOverview['available']) }}%)</span></strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="d-flex align-items-center gap-2 text-secondary">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #10b981;"></span> Issued / On Loan
                    </span>
                    <strong class="text-dark">{{ number_format($booksOverview['issued']) }} <span class="text-muted fw-normal">({{ $pct($booksOverview['issued']) }}%)</span></strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="d-flex align-items-center gap-2 text-secondary">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #f59e0b;"></span> Reserved
                    </span>
                    <strong class="text-dark">{{ number_format($booksOverview['reserved']) }} <span class="text-muted fw-normal">({{ $pct($booksOverview['reserved']) }}%)</span></strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="d-flex align-items-center gap-2 text-secondary">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #ef4444;"></span> Maintenance / Lost
                    </span>
                    <strong class="text-dark">{{ number_format($booksOverview['lost_damaged']) }} <span class="text-muted fw-normal">({{ $pct($booksOverview['lost_damaged']) }}%)</span></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Issued Transactions -->
    <div class="col-xl-8 col-lg-7 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-primary"></i> Recent Issued Books &amp; Loans
                </h6>
                <a href="{{ route('circulation.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.78rem;">
                    View Circulation <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table-modern-clean">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Patron</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(array_slice($recentTransactions->toArray(), 0, 5) as $transaction)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $transaction['book_title'] }}">
                                    {{ $transaction['book_title'] }}
                                </div>
                            </td>
                            <td class="text-secondary small">{{ $transaction['member_name'] }}</td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($transaction['issue_date'])->format('d M Y') }}</td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($transaction['due_date'])->format('d M Y') }}</td>
                            <td>
                                @if($transaction['status'] === 'issued')
                                    <span class="badge bg-success-subtle text-success border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Issued
                                    </span>
                                @elseif($transaction['status'] === 'overdue')
                                    <span class="badge bg-danger-subtle text-danger border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>Overdue
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        {{ ucfirst($transaction['status']) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No circulation transactions recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: New Members, Live Audit Activity, Overdue Books Attention -->
<div class="row g-4 mb-4">
    <!-- New Members -->
    <div class="col-xl-4 col-md-6 animate-in">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus-fill text-success"></i> New Members
                </h6>
                <a href="{{ route('admin.users.index') }}" class="small text-primary text-decoration-none fw-semibold">View All</a>
            </div>
            
            <div class="d-flex flex-column gap-2">
                @forelse($newMembers as $member)
                @php
                    $initials = collect(explode(' ', $member->name))->map(fn($s) => strtoupper(substr($s, 0, 1)))->take(2)->join('');
                    $memberIdStr = $member->member_id ?: 'MEM' . str_pad($member->id, 4, '0', STR_PAD_LEFT);
                @endphp
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: rgba(241, 245, 249, 0.4); border: 1px solid rgba(226, 232, 240, 0.6);">
                    <div class="d-flex align-items-center gap-2.5">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                            {{ $initials }}
                        </div>
                        <div>
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.84rem; max-width: 140px;">{{ $member->name }}</div>
                            <div class="text-muted font-monospace" style="font-size: 0.7rem;">{{ $memberIdStr }}</div>
                        </div>
                    </div>
                    <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                        {{ $member->created_at->isToday() ? 'Today' : ($member->created_at->isYesterday() ? 'Yesterday' : $member->created_at->format('d M')) }}
                    </span>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">No new registered members.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Live System Activity -->
    <div class="col-xl-4 col-md-6 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-activity text-primary"></i> System Activity
                </h6>
                <a href="{{ route('admin.activities.index') }}" class="small text-primary text-decoration-none fw-semibold">Audit Logs</a>
            </div>
            
            <div class="d-flex flex-column gap-2">
                @forelse($systemActivities as $activity)
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: rgba(241, 245, 249, 0.4); border: 1px solid rgba(226, 232, 240, 0.6);">
                    <div class="d-flex align-items-center gap-2.5">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: rgba(99, 102, 241, 0.1); color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <i class="bi {{ $activity['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.82rem; max-width: 140px;">{{ $activity['title'] }}</div>
                            <div class="text-muted small text-truncate" style="font-size: 0.7rem; max-width: 150px;">{{ $activity['subtitle'] }}</div>
                        </div>
                    </div>
                    <span class="text-muted" style="font-size: 0.68rem;">{{ $activity['time'] }}</span>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">No recent activities logged.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Overdue Attention List -->
    <div class="col-xl-4 col-md-12 animate-in" style="animation-delay: 0.2s;">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-bell-fill text-danger"></i> Overdue Attention
                </h6>
                <a href="{{ route('admin.reports.overdue') }}" class="small text-danger text-decoration-none fw-semibold">View All</a>
            </div>
            
            <div class="d-flex flex-column gap-2">
                @forelse($overdueBooksList as $overdue)
                @php
                    $daysOverdue = (int) round(abs(\Carbon\Carbon::parse($overdue->due_date)->diffInDays(now())));
                @endphp
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.15);">
                    <div>
                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.84rem; max-width: 170px;">
                            {{ $overdue->bookCopy->book->title ?? 'Library Book' }}
                        </div>
                        <div class="text-muted font-monospace" style="font-size: 0.7rem;">
                            {{ $overdue->user->name ?? 'Patron' }} ({{ $overdue->user->member_id ?? 'MEM' . str_pad($overdue->user_id, 4, '0', STR_PAD_LEFT) }})
                        </div>
                    </div>
                    <span class="badge bg-danger text-white font-monospace rounded-pill" style="font-size: 0.68rem;">
                        {{ $daysOverdue }}d Overdue
                    </span>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-check-circle text-success d-block mb-1" style="font-size: 1.4rem;"></i>
                    All loans are within due dates!
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let booksChartInstance = null;

        // Books Overview Doughnut Chart
        const ctx = document.getElementById('booksOverviewChart');
        if (ctx) {
            const booksData = {!! json_encode($booksOverview) !!};
            
            booksChartInstance = new Chart(ctx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Issued', 'Reserved', 'Lost / Damaged'],
                    datasets: [{
                        data: [
                            booksData.available, 
                            booksData.issued, 
                            booksData.reserved, 
                            booksData.lost_damaged
                        ],
                        backgroundColor: [
                            '#4f46e5', // Indigo
                            '#10b981', // Emerald
                            '#f59e0b', // Amber
                            '#ef4444'  // Red
                        ],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '76%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) label += ': ';
                                    if (context.parsed !== null) {
                                        label += new Intl.NumberFormat().format(context.parsed);
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Real-Time Database Polling (Every 8 Seconds)
        function fetchRealtimeData() {
            fetch('{{ route("dashboard.realtime") }}')
                .then(res => res.json())
                .then(data => {
                    if (data && data.stats) {
                        const totalBooks = document.getElementById('stat-total-books');
                        if (totalBooks && data.stats.total_books !== undefined) {
                            totalBooks.innerText = new Intl.NumberFormat().format(data.stats.total_books);
                        }

                        const totalMembers = document.getElementById('stat-total-members');
                        if (totalMembers && data.stats.total_users !== undefined) {
                            totalMembers.innerText = new Intl.NumberFormat().format(data.stats.total_users);
                        }

                        const booksIssued = document.getElementById('stat-books-issued');
                        if (booksIssued && data.books_overview && data.books_overview.issued !== undefined) {
                            booksIssued.innerText = new Intl.NumberFormat().format(data.books_overview.issued);
                        }

                        const overdueBooks = document.getElementById('stat-overdue-books');
                        if (overdueBooks && data.stats.overdue_books !== undefined) {
                            overdueBooks.innerText = new Intl.NumberFormat().format(data.stats.overdue_books);
                        }

                        if (booksChartInstance && data.books_overview) {
                            booksChartInstance.data.datasets[0].data = [
                                data.books_overview.available,
                                data.books_overview.issued,
                                data.books_overview.reserved,
                                data.books_overview.lost_damaged
                            ];
                            booksChartInstance.update();
                        }
                    }
                })
                .catch(err => console.debug('Realtime polling:', err));
        }

        setInterval(fetchRealtimeData, 8000);
    });
</script>
@endsection
