@extends('layouts.app')

@section('page-title', 'Popular Books Report')

@section('extra-css')
<style>
    /* Entrance Animation */
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Top Header Banner */
    .report-header-banner {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px 28px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .report-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #f59e0b, #ef4444, var(--primary));
    }
    .header-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .header-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(239, 68, 68, 0.15));
        border: 1px solid rgba(245, 158, 11, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #f59e0b;
        box-shadow: 0 0 20px rgba(245, 158, 11, 0.2);
    }
    .header-group h2 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        letter-spacing: -0.4px;
        color: var(--text-primary);
    }
    .header-group p {
        margin: 0;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Report Navigation Tabs */
    .report-nav-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .report-nav-btn {
        background: var(--bg-glass);
        color: var(--text-secondary);
        border: 1px solid var(--border-subtle);
        padding: 8px 16px;
        border-radius: var(--radius-sm);
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .report-nav-btn:hover {
        background: var(--bg-card-hover);
        color: var(--text-primary);
        border-color: var(--border-glow);
        transform: translateY(-1px);
    }
    .report-nav-btn.active {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #ffffff !important;
        border-color: #f59e0b;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
    }

    /* Period Filter Card */
    .filter-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 18px 24px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    .period-btn-group {
        display: flex;
        gap: 8px;
    }
    .period-tab-btn {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-secondary);
        padding: 8px 18px;
        border-radius: var(--radius-sm);
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .period-tab-btn:hover {
        background: var(--bg-card-hover);
        color: var(--text-primary);
        border-color: var(--border-glow);
    }
    .period-tab-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: var(--shadow-glow);
    }

    .btn-export-btn {
        background: var(--bg-glass);
        color: var(--text-primary);
        border: 1px solid var(--border-subtle);
        padding: 9px 18px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.86rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-export-btn:hover {
        background: var(--bg-card-hover);
        border-color: var(--border-glow);
        color: var(--primary-light);
        transform: translateY(-1px);
    }

    /* Podium Cards for Top 3 */
    .podium-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .podium-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .podium-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-glow);
    }
    .podium-card.rank-1 {
        border-color: rgba(245, 158, 11, 0.4);
        background: linear-gradient(145deg, var(--bg-card), rgba(245, 158, 11, 0.05));
    }
    .podium-card.rank-2 {
        border-color: rgba(148, 163, 184, 0.4);
        background: linear-gradient(145deg, var(--bg-card), rgba(148, 163, 184, 0.05));
    }
    .podium-card.rank-3 {
        border-color: rgba(217, 119, 6, 0.4);
        background: linear-gradient(145deg, var(--bg-card), rgba(217, 119, 6, 0.05));
    }
    .badge-rank-crown {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .rank-1 .badge-rank-crown { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
    .rank-2 .badge-rank-crown { background: linear-gradient(135deg, #94a3b8, #64748b); color: white; }
    .rank-3 .badge-rank-crown { background: linear-gradient(135deg, #b45309, #78350f); color: white; }

    .podium-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 12px 0 4px 0;
        line-height: 1.3;
    }
    .podium-author {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-bottom: 16px;
    }
    .podium-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 0.9rem;
        padding: 6px 14px;
        border-radius: 20px;
        width: fit-content;
    }
    .rank-1 .podium-count-badge { background: rgba(245, 158, 11, 0.15); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3); }
    .rank-2 .podium-count-badge { background: rgba(148, 163, 184, 0.15); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.3); }
    .rank-3 .podium-count-badge { background: rgba(217, 119, 6, 0.15); color: #d97706; border: 1px solid rgba(217, 119, 6, 0.3); }

    /* Table Container */
    .report-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .report-table-wrapper {
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        overflow: hidden;
        background: var(--bg-glass);
    }
    .report-table {
        width: 100%;
        margin-bottom: 0;
        color: var(--text-primary);
        border-collapse: collapse;
    }
    .report-table th {
        background: rgba(99, 102, 241, 0.12);
        border-bottom: 1px solid var(--border-subtle);
        padding: 14px 18px;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: var(--text-muted);
        white-space: nowrap;
    }
    .report-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-subtle);
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .report-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.06);
    }
    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Rank Number Badges */
    .rank-badge {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.86rem;
    }
    .rank-badge.top-1 { background: rgba(245, 158, 11, 0.2); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.4); }
    .rank-badge.top-2 { background: rgba(148, 163, 184, 0.2); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.4); }
    .rank-badge.top-3 { background: rgba(217, 119, 6, 0.2); color: #d97706; border: 1px solid rgba(217, 119, 6, 0.4); }
    .rank-badge.normal { background: var(--bg-input); color: var(--text-muted); border: 1px solid var(--border-subtle); }

    /* Progress bar */
    .popularity-bar-container {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        max-width: 220px;
    }
    .popularity-bar-bg {
        flex: 1;
        height: 8px;
        border-radius: 4px;
        background: var(--bg-input);
        overflow: hidden;
        position: relative;
    }
    .popularity-bar-fill {
        height: 100%;
        border-radius: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        transition: width 0.6s ease;
    }

    /* Borrow Count Badge */
    .borrow-count-pill {
        background: rgba(99, 102, 241, 0.15);
        color: var(--primary-light);
        border: 1px solid rgba(99, 102, 241, 0.3);
        font-weight: 800;
        font-size: 0.84rem;
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">

    {{-- Header Banner --}}
    <div class="report-header-banner">
        <div class="header-group">
            <div class="header-icon">
                <i class="bi bi-fire"></i>
            </div>
            <div>
                <h2>Most Popular & Trending Books</h2>
                <!-- <p>Track top requested titles, checkout frequency, and reader demand analytics.</p> -->
            </div>
        </div>

        {{-- Report Navigation Tabs --}}
        <div class="report-nav-tabs">
            <a href="{{ route('admin.reports.issues') }}" class="report-nav-btn">
                <i class="bi bi-journal-arrow-up"></i> Issues
            </a>
            <a href="{{ route('admin.reports.overdue') }}" class="report-nav-btn">
                <i class="bi bi-clock-history"></i> Overdue
            </a>
            <a href="{{ route('admin.reports.popular') }}" class="report-nav-btn active">
                <i class="bi bi-fire"></i> Popular
            </a>
            <a href="{{ route('admin.reports.fines') }}" class="report-nav-btn">
                <i class="bi bi-cash-stack"></i> Fines
            </a>
        </div>
    </div>

    {{-- Period Filter & Export Bar --}}
    <div class="filter-card">
        <div>
            <span style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.8px;display:block;margin-bottom:6px;">Select Timeframe</span>
            <div class="period-btn-group">
                <a href="{{ route('admin.reports.popular', ['period' => 'month']) }}" class="period-tab-btn {{ $period === 'month' ? 'active' : '' }}">
                    <i class="bi bi-calendar-month me-1"></i> Last 30 Days
                </a>
                <a href="{{ route('admin.reports.popular', ['period' => 'quarter']) }}" class="period-tab-btn {{ $period === 'quarter' ? 'active' : '' }}">
                    <i class="bi bi-calendar3 me-1"></i> Last Quarter (90 Days)
                </a>
                <a href="{{ route('admin.reports.popular', ['period' => 'year']) }}" class="period-tab-btn {{ $period === 'year' ? 'active' : '' }}">
                    <i class="bi bi-calendar-check me-1"></i> Last Year (365 Days)
                </a>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.reports.export', ['type' => 'popular', 'format' => 'csv', 'period' => $period]) }}" class="btn-export-btn">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>

    {{-- Top 3 Podium Showcase Cards (if data exists) --}}
    @if($popularBooks->count() >= 1)
        @php
            $maxBorrow = $popularBooks->first()->borrow_count ?? 1;
        @endphp
        <div class="podium-grid">
            @foreach($popularBooks->take(3) as $index => $topBook)
                <div class="podium-card rank-{{ $index + 1 }}">
                    <div class="badge-rank-crown">
                        @if($index === 0)
                            <i class="bi bi-trophy-fill"></i>
                        @elseif($index === 1)
                            <i class="bi bi-award-fill"></i>
                        @else
                            <i class="bi bi-patch-check-fill"></i>
                        @endif
                    </div>
                    <div>
                        <span style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);">
                            RANK #{{ $index + 1 }}
                        </span>
                        <div class="podium-title">{{ $topBook->title }}</div>
                        <div class="podium-author">by {{ $topBook->author ?? 'Unknown Author' }}</div>
                    </div>
                    <div>
                        <div class="podium-count-badge mb-2">
                            <i class="bi bi-book-half"></i> {{ $topBook->borrow_count }} {{ Str::plural('Borrow', $topBook->borrow_count) }}
                        </div>
                        <div class="popularity-bar-bg" style="width:100%;">
                            <div class="popularity-bar-fill" style="width: {{ min(100, round(($topBook->borrow_count / max($maxBorrow, 1)) * 100)) }}%;"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Popular Books Leaderboard Table --}}
    <div class="report-table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold" style="font-size:1.05rem;color:var(--text-primary);">
                <i class="bi bi-bar-chart-line me-1" style="color:var(--primary-light);"></i> Top Borrowed Leaderboard
            </h5>
            <span class="text-muted small">
                Showing Top 20 titles for <strong>{{ ucfirst($period) }}</strong>
            </span>
        </div>

        <div class="report-table-wrapper">
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:60px;text-align:center;">Rank</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Demand Level</th>
                            <th style="text-align:right;">Total Borrows</th>
                            <th style="width:110px;text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $maxCount = $popularBooks->first()->borrow_count ?? 1;
                        @endphp
                        @forelse ($popularBooks as $index => $book)
                        @php
                            $percentage = min(100, round(($book->borrow_count / max($maxCount, 1)) * 100));
                        @endphp
                        <tr>
                            <td style="text-align:center;">
                                @if($index === 0)
                                    <span class="rank-badge top-1" title="1st Place"><i class="bi bi-trophy-fill"></i></span>
                                @elseif($index === 1)
                                    <span class="rank-badge top-2" title="2nd Place">2</span>
                                @elseif($index === 2)
                                    <span class="rank-badge top-3" title="3rd Place">3</span>
                                @else
                                    <span class="rank-badge normal">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-book-half" style="color:var(--primary-light);font-size:18px;"></i>
                                    <span style="font-weight:700;color:var(--text-primary);">{{ $book->title }}</span>
                                </div>
                            </td>
                            <td style="color:var(--text-secondary);">
                                {{ $book->author ?? '—' }}
                            </td>
                            <td>
                                <div class="popularity-bar-container">
                                    <div class="popularity-bar-bg">
                                        <div class="popularity-bar-fill" style="width: {{ $percentage }}%;"></div>
                                    </div>
                                    <span style="font-size:0.78rem;font-weight:700;color:var(--text-muted);">{{ $percentage }}%</span>
                                </div>
                            </td>
                            <td style="text-align:right;">
                                <span class="borrow-count-pill">
                                    <i class="bi bi-journal-check"></i> {{ number_format($book->borrow_count) }}
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm"
                                   style="background:rgba(99,102,241,0.15);color:var(--primary-light);border-radius:6px;padding:4px 10px;font-size:0.8rem;font-weight:600;text-decoration:none;"
                                   title="View Book Details">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div style="color:var(--text-muted); opacity: 0.6;">
                                    <i class="bi bi-journal-x" style="font-size:48px;"></i>
                                    <p class="mt-2 fw-semibold" style="font-size:1rem;">No book checkout activity recorded for this period</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
