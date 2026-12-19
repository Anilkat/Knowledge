@extends('layouts.app')

@section('page-title', 'Transaction Monitor')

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
    .txn-header-banner {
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
    .txn-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--accent), #3b82f6);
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

    .live-pulse-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 8px #22c55e;
        animation: pulseDot 1.5s infinite;
    }
    @keyframes pulseDot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.5; }
    }

    /* Stat Cards Grid */
    .txn-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .txn-stat-card {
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
    .txn-stat-card:hover {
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
    .stat-ico.today { background: rgba(99, 102, 241, 0.15); color: var(--primary-light); }
    .stat-ico.issues { background: rgba(16, 185, 129, 0.15); color: #34d399; }
    .stat-ico.returns { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
    .stat-ico.operators { background: rgba(168, 85, 247, 0.15); color: #c084fc; }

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
        grid-template-columns: 1fr 1fr 1.2fr auto auto;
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
    .btn-reset-btn {
        background: var(--bg-glass);
        color: var(--text-secondary);
        border: 1px solid var(--border-subtle);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-reset-btn:hover {
        background: rgba(239, 68, 68, 0.15);
        color: var(--danger);
        border-color: rgba(239, 68, 68, 0.3);
    }

    /* Table Container */
    .txn-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .txn-table-wrapper {
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        overflow: hidden;
        background: var(--bg-glass);
    }
    .txn-table {
        width: 100%;
        margin-bottom: 0;
        color: var(--text-primary);
        border-collapse: collapse;
    }
    .txn-table th {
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
    .txn-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-subtle);
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .txn-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.06);
    }
    .txn-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Action Badges */
    .badge-action-type {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        letter-spacing: 0.3px;
    }
    .action-issue  { background: rgba(16, 185, 129, 0.18); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .action-return { background: rgba(59, 130, 246, 0.18); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
    .action-user   { background: rgba(168, 85, 247, 0.18); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }
    .action-system { background: rgba(148, 163, 184, 0.18); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.3); }

    /* IP Badge */
    .ip-code-badge {
        font-family: monospace;
        font-size: 0.78rem;
        padding: 3px 8px;
        border-radius: 6px;
        background: var(--bg-input);
        color: var(--text-secondary);
        border: 1px solid var(--border-subtle);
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

    /* Modal Glass Styling */
    .glass-modal .modal-content {
        background: var(--bg-sidebar);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        box-shadow: var(--shadow-card);
        color: var(--text-primary);
        backdrop-filter: blur(20px);
    }
    .glass-modal .modal-header {
        border-bottom: 1px solid var(--border-subtle);
    }
    .glass-modal .modal-footer {
        border-top: 1px solid var(--border-subtle);
    }
    .json-code-block {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 14px;
        font-family: monospace;
        font-size: 0.82rem;
        color: var(--primary-light);
        max-height: 240px;
        overflow-y: auto;
        white-space: pre-wrap;
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">

    {{-- Header Banner --}}
    <div class="txn-header-banner">
        <div class="header-group">
            <div class="header-icon">
                <i class="bi bi-activity"></i>
            </div>
            <div>
                <h2>Real-Time Transaction</h2>
                <!-- <p>Monitor system events, book checkouts, returns, user actions, and security logs.</p> -->
            </div>
        </div>

        <!-- <div class="d-flex align-items-center gap-3">
            <div class="live-pulse-badge">
                <span class="pulse-dot"></span> Live Audit Logging
            </div>
        </div> -->
    </div>

    {{-- Stat Cards Grid --}}
    <div class="txn-stats-grid">
        <div class="txn-stat-card">
            <div>
                <div class="stat-val">{{ number_format($stats['today_transactions']) }}</div>
                <div class="stat-lbl">Today's Transactions</div>
            </div>
            <div class="stat-ico today">
                <i class="bi bi-arrow-left-right"></i>
            </div>
        </div>

        <div class="txn-stat-card">
            <div>
                <div class="stat-val" style="color:var(--success);">{{ number_format($stats['total_issues']) }}</div>
                <div class="stat-lbl">Issues Logged</div>
            </div>
            <div class="stat-ico issues">
                <i class="bi bi-box-arrow-down"></i>
            </div>
        </div>

        <div class="txn-stat-card">
            <div>
                <div class="stat-val" style="color:#60a5fa;">{{ number_format($stats['total_returns']) }}</div>
                <div class="stat-lbl">Returns Logged</div>
            </div>
            <div class="stat-ico returns">
                <i class="bi bi-box-arrow-up"></i>
            </div>
        </div>

        <div class="txn-stat-card">
            <div>
                @php
                    $operatorCount = \App\Models\SystemLog::distinct('user_id')->count('user_id');
                @endphp
                <div class="stat-val" style="color:#c084fc;">{{ number_format($operatorCount) }}</div>
                <div class="stat-lbl">Active Operators</div>
            </div>
            <div class="stat-ico operators">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.transactions.index') }}">
            <div class="filter-grid">
                <div>
                    <label class="form-lbl">Filter Date</label>
                    <input type="date" name="date" class="custom-filter-input" value="{{ request('date') }}">
                </div>

                <div>
                    <label class="form-lbl">Action Type</label>
                    <select name="status" class="custom-filter-input custom-filter-select">
                        <option value="">All Action Types</option>
                        <option value="book_issued" {{ request('status') === 'book_issued' ? 'selected' : '' }}>Book Issued</option>
                        <option value="book_returned" {{ request('status') === 'book_returned' ? 'selected' : '' }}>Book Returned</option>
                        <option value="user_created" {{ request('status') === 'user_created' ? 'selected' : '' }}>User Created</option>
                    </select>
                </div>

                <div>
                    <label class="form-lbl">Operator / User</label>
                    <select name="librarian" class="custom-filter-input custom-filter-select">
                        <option value="">All Users / Operators</option>
                        @foreach(\App\Models\User::orderBy('name')->get() as $u)
                            <option value="{{ $u->id }}" {{ request('librarian') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-filter-btn">
                        <i class="bi bi-funnel-fill"></i> Filter Log
                    </button>
                </div>

                <div>
                    @if(request()->hasAny(['date', 'status', 'librarian']))
                    <a href="{{ route('admin.transactions.index') }}" class="btn-reset-btn" title="Reset Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Transactions Data Table --}}
    <div class="txn-table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold" style="font-size:1.05rem;color:var(--text-primary);">
                <i class="bi bi-list-task me-1" style="color:var(--primary-light);"></i> Transaction Feed
            </h5>
            <span class="text-muted small">
                Showing latest logs sorted by date
            </span>
        </div>

        <div class="txn-table-wrapper">
            <div class="table-responsive">
                <table class="txn-table">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Action Event</th>
                            <th>Operator / User</th>
                            <th>Entity Model</th>
                            <th>IP Address</th>
                            <th style="width:100px;text-align:right;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                        @php
                            $actionName = strtolower($transaction->action);
                            $badgeClass = match(true) {
                                str_contains($actionName, 'issue')  => 'action-issue',
                                str_contains($actionName, 'return') => 'action-return',
                                str_contains($actionName, 'user')   => 'action-user',
                                default                             => 'action-system',
                            };
                            $iconClass = match(true) {
                                str_contains($actionName, 'issue')  => 'bi-box-arrow-down',
                                str_contains($actionName, 'return') => 'bi-box-arrow-up',
                                str_contains($actionName, 'user')   => 'bi-person-plus',
                                default                             => 'bi-terminal',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:700;color:var(--text-primary);">
                                    {{ $transaction->created_at->format('M d, Y') }}
                                </div>
                                <div style="font-size:0.78rem;color:var(--text-muted);">
                                    <i class="bi bi-clock me-1"></i>{{ $transaction->created_at->format('h:i:s A') }}
                                    <span style="font-size:0.72rem;opacity:0.8;">({{ $transaction->created_at->diffForHumans() }})</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-action-type {{ $badgeClass }}">
                                    <i class="bi {{ $iconClass }}"></i> {{ str_replace('_', ' ', ucfirst($transaction->action)) }}
                                </span>
                            </td>
                            <td>
                                <div class="user-pill">
                                    <div class="user-avatar-sm">
                                        {{ strtoupper(substr($transaction->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:var(--text-primary);">{{ $transaction->user->name ?? 'System Process' }}</div>
                                        <div style="font-size:0.78rem;color:var(--text-muted);">{{ $transaction->user->email ?? 'Automated' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($transaction->model_type)
                                    <span class="badge" style="background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-subtle);padding:4px 10px;border-radius:6px;">
                                        {{ class_basename($transaction->model_type) }} #{{ $transaction->model_id ?? 'N/A' }}
                                    </span>
                                @else
                                    <span style="color:var(--text-muted);font-size:0.82rem;">General Log</span>
                                @endif
                            </td>
                            <td>
                                <span class="ip-code-badge">
                                    <i class="bi bi-hdd-network me-1"></i>{{ $transaction->ip_address ?? '127.0.0.1' }}
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <button type="button" class="btn btn-sm"
                                        style="background:rgba(99,102,241,0.15);color:var(--primary-light);border-radius:6px;padding:4px 10px;font-size:0.8rem;font-weight:600;"
                                        onclick="showTxnDetail({{ json_encode($transaction) }}, '{{ addslashes($transaction->user->name ?? 'System') }}')">
                                    <i class="bi bi-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div style="color:var(--text-muted); opacity: 0.6;">
                                    <i class="bi bi-activity" style="font-size:48px;"></i>
                                    <p class="mt-2 fw-semibold" style="font-size:1rem;">No transactions found for the selected filters</p>
                                    @if(request()->hasAny(['date', 'status', 'librarian']))
                                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-secondary mt-1">Clear Filters</a>
                                    @endif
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
                Showing <strong>{{ $transactions->firstItem() ?? 0 }}</strong> to <strong>{{ $transactions->lastItem() ?? 0 }}</strong> of <strong>{{ $transactions->total() }}</strong> total log entries
            </div>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>

    </div>

</div>

{{-- Transaction Detail Modal --}}
<div class="modal fade glass-modal" id="transactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTxnTitle">
                    <i class="bi bi-info-circle me-2" style="color:var(--primary-light);"></i> Transaction Log Detail
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-lbl">Operator Name</label>
                        <div id="modalUser" class="fw-bold" style="color:var(--text-primary);"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-lbl">Action Code</label>
                        <div id="modalAction" class="fw-bold" style="color:var(--primary-light);"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-lbl">Timestamp</label>
                        <div id="modalTime" style="color:var(--text-secondary);"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-lbl">IP & Client</label>
                        <div id="modalIp" style="color:var(--text-secondary);font-family:monospace;"></div>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-lbl">Log Payload / Changes</label>
                    <div id="modalPayload" class="json-code-block"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    function showTxnDetail(txn, userName) {
        document.getElementById('modalUser').textContent = userName;
        document.getElementById('modalAction').textContent = txn.action;
        document.getElementById('modalTime').textContent = new Date(txn.created_at).toLocaleString();
        document.getElementById('modalIp').textContent = (txn.ip_address || '127.0.0.1') + ' (' + (txn.user_agent ? txn.user_agent.substring(0, 40) + '...' : 'Unknown Agent') + ')';
        
        let payload = txn.changes ? JSON.stringify(txn.changes, null, 2) : (txn.model_type ? JSON.stringify({ model: txn.model_type, model_id: txn.model_id }, null, 2) : 'No payload details stored.');
        document.getElementById('modalPayload').textContent = payload;
        
        const modal = new bootstrap.Modal(document.getElementById('transactionModal'));
        modal.show();
    }
</script>
@endsection
