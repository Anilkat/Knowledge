@extends('layouts.app')

@section('page-title', 'Book Issue Reports')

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
        background: linear-gradient(90deg, var(--primary), var(--accent), #a78bfa);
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
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(6, 214, 160, 0.15));
        border: 1px solid rgba(99, 102, 241, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--primary-light);
        box-shadow: var(--shadow-glow);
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
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #ffffff !important;
        border-color: var(--primary);
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
    }

    /* Stat Cards Grid */
    .report-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .report-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 20px 22px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .report-stat-card:hover {
        transform: translateY(-4px);
        border-color: var(--border-glow);
        box-shadow: var(--shadow-glow);
    }
    .stat-val {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--text-primary);
        letter-spacing: -0.5px;
    }
    .stat-lbl {
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-top: 4px;
    }
    .stat-ico {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .stat-ico.total { background: rgba(99, 102, 241, 0.15); color: var(--primary-light); }
    .stat-ico.active { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
    .stat-ico.returned { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .stat-ico.rate { background: rgba(6, 214, 160, 0.15); color: var(--accent); }

    /* Filter Card */
    .filter-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 20px 24px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr auto auto;
        gap: 16px;
        align-items: end;
    }
    @media(max-width: 768px) {
        .filter-grid { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 576px) {
        .filter-grid { grid-template-columns: 1fr; }
    }
    .form-lbl {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 6px;
        display: block;
    }
    .custom-date-input {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.88rem;
        transition: all 0.25s ease;
    }
    .custom-date-input:focus {
        background: var(--bg-card-hover);
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }
    .btn-filter-btn {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 42px;
        transition: all 0.2s ease;
    }
    .btn-filter-btn:hover {
        opacity: 0.92;
        transform: translateY(-1px);
    }
    .btn-export-btn {
        background: var(--bg-glass);
        color: var(--text-primary);
        border: 1px solid var(--border-subtle);
        padding: 10px 18px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 42px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-export-btn:hover {
        background: var(--bg-card-hover);
        border-color: var(--border-glow);
        color: var(--primary-light);
        transform: translateY(-1px);
    }

    /* Date Preset Pills */
    .date-presets {
        display: flex;
        gap: 8px;
        margin-top: 14px;
        flex-wrap: wrap;
    }
    .preset-pill {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-secondary);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .preset-pill:hover {
        background: var(--bg-card-hover);
        color: var(--primary-light);
        border-color: var(--border-glow);
    }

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

    /* User & Book Cells */
    .user-pill {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar-sm {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #a78bfa);
        color: white;
        font-weight: 700;
        font-size: 0.84rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .book-title-cell {
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Status Pill Badges */
    .badge-issue-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .issue-returned { background: rgba(16, 185, 129, 0.18); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .issue-active   { background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
    .issue-overdue  { background: rgba(239, 68, 68, 0.18); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }

    /* Custom Pagination Styling */
    .pagination-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--border-subtle);
    }
    .pagination-info {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    .pagination-info strong {
        color: var(--text-primary);
        font-weight: 700;
    }
    .pagination {
        margin: 0;
        gap: 6px;
        display: flex;
        align-items: center;
    }
    .pagination .page-item .page-link {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-secondary);
        border-radius: var(--radius-sm) !important;
        padding: 8px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
    }
    .pagination .page-item:hover .page-link {
        background: var(--bg-card-hover);
        color: var(--primary-light);
        border-color: var(--border-glow);
        transform: translateY(-2px);
    }
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
        border-color: var(--primary) !important;
        color: #ffffff !important;
        font-weight: 800;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
    }
    .pagination .page-item.disabled .page-link {
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-muted);
        opacity: 0.5;
        border-color: var(--border-subtle);
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">

    {{-- Top Header Banner --}}
    <div class="report-header-banner">
        <div class="header-group">
            <div class="header-icon">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
            </div>
            <div>
                <h2>Book Issue & Circulation Reports</h2>
                <!-- <p>Track book checkouts, active loans, return rates, and librarian transactions.</p> -->
            </div>
        </div>

        {{-- Quick Nav Tabs --}}
        <div class="report-nav-tabs">
            <a href="{{ route('admin.reports.issues') }}" class="report-nav-btn active">
                <i class="bi bi-journal-arrow-up"></i> Issues
            </a>
            <a href="{{ route('admin.reports.overdue') }}" class="report-nav-btn">
                <i class="bi bi-clock-history"></i> Overdue
            </a>
            <a href="{{ route('admin.reports.popular') }}" class="report-nav-btn">
                <i class="bi bi-fire"></i> Popular
            </a>
            <a href="{{ route('admin.reports.fines') }}" class="report-nav-btn">
                <i class="bi bi-cash-stack"></i> Fines
            </a>
        </div>
    </div>

    {{-- Stat Cards Grid --}}
    <div class="report-stats-grid">
        <div class="report-stat-card">
            <div>
                <div class="stat-val">{{ number_format($stats['total_issues']) }}</div>
                <div class="stat-lbl">Total Issues</div>
            </div>
            <div class="stat-ico total">
                <i class="bi bi-book"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                <div class="stat-val" style="color:var(--warning);">{{ number_format($stats['active_issues']) }}</div>
                <div class="stat-lbl">Active Loans</div>
            </div>
            <div class="stat-ico active">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                <div class="stat-val" style="color:var(--success);">{{ number_format($stats['returned']) }}</div>
                <div class="stat-lbl">Returned Copies</div>
            </div>
            <div class="stat-ico returned">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                @php
                    $returnRate = $stats['total_issues'] > 0
                        ? round(($stats['returned'] / $stats['total_issues']) * 100, 1)
                        : 0;
                @endphp
                <div class="stat-val" style="color:var(--accent);">{{ $returnRate }}%</div>
                <div class="stat-lbl">Return Rate</div>
            </div>
            <div class="stat-ico rate">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
        </div>
    </div>

    {{-- Date Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.reports.issues') }}" id="dateFilterForm">
            <div class="filter-grid">
                <div>
                    <label class="form-lbl">Start Date</label>
                    <input type="date" name="start_date" class="custom-date-input" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-lbl">End Date</label>
                    <input type="date" name="end_date" class="custom-date-input" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div>
                    <button type="submit" class="btn-filter-btn">
                        <i class="bi bi-funnel-fill"></i> Filter Range
                    </button>
                </div>
                <div>
                    <a href="{{ route('admin.reports.export', ['type' => 'issues', 'format' => 'csv']) }}" class="btn-export-btn">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
            </div>

            {{-- Preset Pills --}}
            <div class="date-presets">
                <span style="font-size:0.76rem;color:var(--text-muted);align-self:center;font-weight:600;">Presets:</span>
                <a href="{{ route('admin.reports.issues', ['start_date' => now()->startOfDay()->format('Y-m-d'), 'end_date' => now()->endOfDay()->format('Y-m-d')]) }}" class="preset-pill">Today</a>
                <a href="{{ route('admin.reports.issues', ['start_date' => now()->subDays(7)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="preset-pill">Last 7 Days</a>
                <a href="{{ route('admin.reports.issues', ['start_date' => now()->subDays(30)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="preset-pill">Last 30 Days</a>
                <a href="{{ route('admin.reports.issues', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" class="preset-pill">This Month</a>
                <a href="{{ route('admin.reports.issues', ['start_date' => now()->subMonth()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->subMonth()->endOfMonth()->format('Y-m-d')]) }}" class="preset-pill">Last Month</a>
            </div>
        </form>
    </div>

    {{-- Issues Data Table --}}
    <div class="report-table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold" style="font-size:1.05rem;color:var(--text-primary);">
                <i class="bi bi-journal-text me-1" style="color:var(--primary-light);"></i> Issues Log
            </h5>
            <span class="text-muted small">
                Range: <strong>{{ $startDate->format('M d, Y') }}</strong> – <strong>{{ $endDate->format('M d, Y') }}</strong>
            </span>
        </div>

        <div class="report-table-wrapper">
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Issue Date</th>
                            <th>Borrower Details</th>
                            <th>Book Information</th>
                            <th>Issued By</th>
                            <th>Due Date</th>
                            <th>Circulation Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($issues as $issue)
                        <tr>
                            <td style="font-weight:600;color:var(--text-primary);">
                                {{ $issue->issue_date->format('M d, Y') }}
                            </td>
                            <td>
                                <div class="user-pill">
                                    <div class="user-avatar-sm">
                                        {{ strtoupper(substr($issue->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:var(--text-primary);">{{ $issue->user->name ?? 'Deleted User' }}</div>
                                        <div style="font-size:0.78rem;color:var(--text-muted);">{{ $issue->user->formatted_member_id ?? $issue->user->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="book-title-cell">
                                    <i class="bi bi-book-half" style="color:var(--primary-light);font-size:16px;"></i>
                                    <div>
                                        <div>{{ $issue->book?->title ?? $issue->bookCopy?->book?->title ?? 'Untitled Book' }}</div>
                                        @if($issue->bookCopy?->copy_number)
                                            <span style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;">Copy #{{ $issue->bookCopy->copy_number }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="color:var(--text-secondary);">
                                <span class="badge" style="background:var(--bg-input);color:var(--text-secondary);border:1px solid var(--border-subtle);padding:4px 9px;border-radius:6px;">
                                    <i class="bi bi-person-badge me-1"></i> {{ $issue->librarian?->name ?? 'System Admin' }}
                                </span>
                            </td>
                            <td style="font-weight:600;color:var(--text-secondary);">
                                {{ $issue->due_date ? $issue->due_date->format('M d, Y') : '—' }}
                            </td>
                            <td>
                                @if ($issue->status === 'returned')
                                    <span class="badge-issue-status issue-returned">
                                        <i class="bi bi-check-circle-fill"></i> Returned
                                    </span>
                                @elseif ($issue->due_date && $issue->due_date < now())
                                    <span class="badge-issue-status issue-overdue">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Overdue
                                    </span>
                                @else
                                    <span class="badge-issue-status issue-active">
                                        <i class="bi bi-hourglass-split"></i> Active Loan
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div style="color:var(--text-muted); opacity: 0.6;">
                                    <i class="bi bi-journal-x" style="font-size:48px;"></i>
                                    <p class="mt-2 fw-semibold" style="font-size:1rem;">No book issue records found for selected date range</p>
                                    <a href="{{ route('admin.reports.issues') }}" class="btn-export-btn mt-2">
                                        Reset Date Filter
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Custom Pagination Footer --}}
        <div class="pagination-footer">
            <div class="pagination-info">
                Showing <strong>{{ $issues->firstItem() ?? 0 }}</strong> to <strong>{{ $issues->lastItem() ?? 0 }}</strong> of <strong>{{ $issues->total() }}</strong> total issue records
            </div>
            <div>
                {{ $issues->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
