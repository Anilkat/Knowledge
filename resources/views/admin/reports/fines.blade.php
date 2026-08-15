@extends('layouts.app')

@section('page-title', 'Library Fine Collections & Reports')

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
        background: linear-gradient(90deg, #10b981, var(--primary), #ef4444);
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
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(99, 102, 241, 0.15));
        border: 1px solid rgba(16, 185, 129, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #34d399;
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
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
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff !important;
        border-color: #10b981;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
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
        font-size: 1.6rem;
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
    .stat-ico.paid { background: rgba(16, 185, 129, 0.15); color: #34d399; }
    .stat-ico.unpaid { background: rgba(239, 68, 68, 0.15); color: #f87171; }
    .stat-ico.waived { background: rgba(148, 163, 184, 0.15); color: #94a3b8; }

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
        grid-template-columns: 1fr 1fr 1fr auto auto;
        gap: 16px;
        align-items: end;
    }
    @media(max-width: 992px) {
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
    .custom-filter-input {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.88rem;
        transition: all 0.25s ease;
    }
    .custom-filter-input:focus {
        background: var(--bg-card-hover);
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }
    .custom-filter-select option {
        background: var(--bg-sidebar);
        color: var(--text-primary);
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

    /* Date Presets */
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

    /* User Profile Cells */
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

    /* Status Badges */
    .badge-fine-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .fine-paid   { background: rgba(16, 185, 129, 0.18); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .fine-unpaid { background: rgba(239, 68, 68, 0.18); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
    .fine-waived { background: rgba(148, 163, 184, 0.18); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.3); }

    /* Fine Amount Tag */
    .fine-amount-badge {
        font-weight: 800;
        font-size: 0.95rem;
        color: var(--text-primary);
        font-family: monospace;
    }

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
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <h2>Library Fine Collections & Dues</h2>
                <p>Track penalty fees, collected revenue, outstanding balances, and waived fines.</p>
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
            <a href="{{ route('admin.reports.popular') }}" class="report-nav-btn">
                <i class="bi bi-fire"></i> Popular
            </a>
            <a href="{{ route('admin.reports.members') }}" class="report-nav-btn">
                <i class="bi bi-person-check"></i> Members
            </a>
            <a href="{{ route('admin.reports.fines') }}" class="report-nav-btn active">
                <i class="bi bi-cash-stack"></i> Fines
            </a>
        </div>
    </div>

    {{-- Stat Cards Grid --}}
    <div class="report-stats-grid">
        <div class="report-stat-card">
            <div>
                <div class="stat-val">Rs. {{ number_format(abs($stats['total_fines']), 2) }}</div>
                <div class="stat-lbl">Total Fines Levied</div>
            </div>
            <div class="stat-ico total">
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                <div class="stat-val" style="color:var(--success);">Rs. {{ number_format(abs($stats['paid_fines']), 2) }}</div>
                <div class="stat-lbl">Collected (Paid)</div>
            </div>
            <div class="stat-ico paid">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                <div class="stat-val" style="color:var(--danger);">Rs. {{ number_format(abs($stats['unpaid_fines']), 2) }}</div>
                <div class="stat-lbl">Outstanding (Unpaid)</div>
            </div>
            <div class="stat-ico unpaid">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>

        <div class="report-stat-card">
            <div>
                <div class="stat-val" style="color:#94a3b8;">Rs. {{ number_format(abs($stats['waived_fines']), 2) }}</div>
                <div class="stat-lbl">Waived Fines</div>
            </div>
            <div class="stat-ico waived">
                <i class="bi bi-slash-circle"></i>
            </div>
        </div>
    </div>

    {{-- Date & Status Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.reports.fines') }}">
            <div class="filter-grid">
                <div>
                    <label class="form-lbl">Start Date</label>
                    <input type="date" name="start_date" class="custom-filter-input" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-lbl">End Date</label>
                    <input type="date" name="end_date" class="custom-filter-input" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-lbl">Fine Status</label>
                    <select name="status" class="custom-filter-input custom-filter-select">
                        <option value="all"    {{ $status === 'all'    ? 'selected' : '' }}>All Statuses</option>
                        <option value="unpaid" {{ $status === 'unpaid' ? 'selected' : '' }}>Unpaid Only</option>
                        <option value="paid"   {{ $status === 'paid'   ? 'selected' : '' }}>Paid Only</option>
                        <option value="waived" {{ $status === 'waived' ? 'selected' : '' }}>Waived Only</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn-filter-btn">
                        <i class="bi bi-funnel-fill"></i> Filter Results
                    </button>
                </div>
                <div>
                    <a href="{{ route('admin.reports.export', ['type' => 'fines', 'format' => 'csv', 'status' => $status]) }}" class="btn-export-btn">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
            </div>

            {{-- Preset Pills --}}
            <div class="date-presets">
                <span style="font-size:0.76rem;color:var(--text-muted);align-self:center;font-weight:600;">Presets:</span>
                <a href="{{ route('admin.reports.fines', ['start_date' => now()->startOfDay()->format('Y-m-d'), 'end_date' => now()->endOfDay()->format('Y-m-d'), 'status' => $status]) }}" class="preset-pill">Today</a>
                <a href="{{ route('admin.reports.fines', ['start_date' => now()->subDays(7)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'status' => $status]) }}" class="preset-pill">Last 7 Days</a>
                <a href="{{ route('admin.reports.fines', ['start_date' => now()->subDays(30)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'status' => $status]) }}" class="preset-pill">Last 30 Days</a>
                <a href="{{ route('admin.reports.fines', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d'), 'status' => $status]) }}" class="preset-pill">This Month</a>
                <a href="{{ route('admin.reports.fines', ['start_date' => now()->subMonths(3)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'status' => $status]) }}" class="preset-pill">Last 90 Days</a>
            </div>
        </form>
    </div>

    {{-- Fines Data Table --}}
    <div class="report-table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold" style="font-size:1.05rem;color:var(--text-primary);">
                <i class="bi bi-receipt me-1" style="color:var(--primary-light);"></i> Fine Penalty Log
            </h5>
            <span class="text-muted small">
                Filtered Status: <strong style="color:var(--text-primary);">{{ ucfirst($status) }}</strong>
            </span>
        </div>

        <div class="report-table-wrapper">
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Patron Details</th>
                            <th>Fine Amount</th>
                            <th>Status</th>
                            <th>Date Issued</th>
                            <th style="width:120px;text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fines as $fine)
                        <tr>
                            <td>
                                <div class="user-pill">
                                    <div class="user-avatar-sm">
                                        {{ strtoupper(substr($fine->user->name ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:var(--text-primary);">{{ $fine->user->name ?? 'Unknown User' }}</div>
                                        <div style="font-size:0.78rem;color:var(--text-muted);">
                                            {{ $fine->user->formatted_member_id ?? $fine->user->email ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fine-amount-badge">
                                    Rs. {{ number_format(abs($fine->fine_amount), 2) }}
                                </span>
                            </td>
                            <td>
                                @if ($fine->paid_status === 'paid')
                                    <span class="badge-fine-status fine-paid">
                                        <i class="bi bi-check-circle-fill"></i> Paid
                                    </span>
                                @elseif ($fine->paid_status === 'waived')
                                    <span class="badge-fine-status fine-waived">
                                        <i class="bi bi-slash-circle-fill"></i> Waived
                                    </span>
                                @else
                                    <span class="badge-fine-status fine-unpaid">
                                        <i class="bi bi-exclamation-circle-fill"></i> Unpaid
                                    </span>
                                @endif
                            </td>
                            <td style="color:var(--text-secondary);">
                                {{ $fine->created_at ? $fine->created_at->format('M d, Y — h:i A') : '—' }}
                            </td>
                            <td style="text-align:right;">
                                @if($fine->user)
                                <a href="{{ route('admin.users.show', $fine->user->id) }}" class="btn btn-sm"
                                   style="background:rgba(99,102,241,0.15);color:var(--primary-light);border-radius:6px;padding:4px 10px;font-size:0.8rem;font-weight:600;text-decoration:none;"
                                   title="View Patron Account">
                                    <i class="bi bi-eye me-1"></i> Patron
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div style="color:var(--text-muted); opacity: 0.6;">
                                    <i class="bi bi-cash-stack" style="font-size:48px;"></i>
                                    <p class="mt-2 fw-semibold" style="font-size:1rem;">No fine records match your filter criteria</p>
                                    <a href="{{ route('admin.reports.fines') }}" class="btn-export-btn mt-2">
                                        Reset Filters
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
                Showing <strong>{{ $fines->firstItem() ?? 0 }}</strong> to <strong>{{ $fines->lastItem() ?? 0 }}</strong> of <strong>{{ $fines->total() }}</strong> fine records
            </div>
            <div>
                {{ $fines->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
