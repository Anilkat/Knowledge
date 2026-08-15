@extends('layouts.app')

@section('page-title', 'User Management')

@section('extra-css')
<style>
    /* Page Animation */
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Page Header Banner */
    .user-header-banner {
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
    .user-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--accent), var(--primary-light));
    }
    .header-title-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .header-icon-box {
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
    .header-title-group h2 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        letter-spacing: -0.4px;
        color: var(--text-primary);
    }
    .header-title-group p {
        margin: 0;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Action Buttons */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-action-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #ffffff !important;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 9px 18px;
        border-radius: var(--radius-sm);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .btn-action-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    }
    .btn-action-secondary {
        background: var(--bg-glass);
        color: var(--text-primary) !important;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 9px 16px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-subtle);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        backdrop-filter: blur(10px);
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .btn-action-secondary:hover {
        background: var(--bg-card-hover);
        border-color: var(--border-glow);
        transform: translateY(-2px);
    }
    .pulse-badge {
        background: rgba(245, 158, 11, 0.2);
        color: var(--warning);
        border: 1px solid rgba(245, 158, 11, 0.4);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.72rem;
        font-weight: 700;
        animation: pulseSlow 2s infinite;
    }
    @keyframes pulseSlow {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.75; transform: scale(1.05); }
    }

    /* Stats Dashboard Grid */
    .user-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .user-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 18px 20px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .user-stat-card:hover {
        transform: translateY(-4px);
        border-color: var(--border-glow);
        box-shadow: var(--shadow-glow);
    }
    .user-stat-info .val {
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--text-primary);
        letter-spacing: -0.5px;
    }
    .user-stat-info .lbl {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-top: 4px;
    }
    .user-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .user-stat-icon.total { background: rgba(99, 102, 241, 0.15); color: var(--primary-light); }
    .user-stat-icon.pending { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
    .user-stat-icon.approved { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .user-stat-icon.rejected { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
    .user-stat-icon.active { background: rgba(168, 85, 247, 0.15); color: #a855f7; }

    /* Filter & Search Bar */
    .search-filter-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 20px 24px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .search-filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 14px;
        align-items: end;
    }
    @media(max-width: 1200px) {
        .search-filter-grid { grid-template-columns: 2fr 1fr 1fr; }
    }
    @media(max-width: 768px) {
        .search-filter-grid { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 576px) {
        .search-filter-grid { grid-template-columns: 1fr; }
    }
    .filter-group-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 6px;
        display: block;
    }
    .filter-input-wrap {
        position: relative;
    }
    .filter-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 15px;
        pointer-events: none;
    }
    .custom-filter-input {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 10px 14px 10px 38px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.88rem;
        transition: all 0.25s ease;
    }
    .custom-filter-select {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.88rem;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .custom-filter-input:focus, .custom-filter-select:focus {
        background: var(--bg-card-hover);
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }
    .custom-filter-select option {
        background: var(--bg-sidebar);
        color: var(--text-primary);
    }
    .btn-filter-submit {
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
        transition: all 0.2s ease;
        height: 42px;
        white-space: nowrap;
    }
    .btn-filter-submit:hover {
        opacity: 0.92;
        transform: translateY(-1px);
    }
    .btn-filter-reset {
        background: var(--bg-glass);
        color: var(--text-secondary);
        border: 1px solid var(--border-subtle);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        height: 42px;
        text-decoration: none;
    }
    .btn-filter-reset:hover {
        background: rgba(239, 68, 68, 0.15);
        color: var(--danger);
        border-color: rgba(239, 68, 68, 0.3);
    }

    /* Floating Bulk Action Bar */
    .bulk-action-banner {
        display: none;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(6, 214, 160, 0.1));
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: var(--radius-sm);
        padding: 12px 20px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        backdrop-filter: blur(12px);
        animation: slideDown 0.3s ease-out;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .bulk-action-banner.visible { display: flex; flex-wrap: wrap; }
    .bulk-count-badge {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--primary-light);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Table Container & Enhancements */
    .table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .table-meta-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .table-meta-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .table-meta-count {
        font-size: 0.82rem;
        color: var(--text-muted);
    }
    .user-table-wrapper {
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        overflow: hidden;
        background: var(--bg-glass);
    }
    .user-table {
        width: 100%;
        margin-bottom: 0;
        color: var(--text-primary);
        border-collapse: collapse;
    }
    .user-table th {
        background: rgba(99, 102, 241, 0.12);
        border-bottom: 1px solid var(--border-subtle);
        padding: 14px 16px;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: var(--text-muted);
        white-space: nowrap;
    }
    .user-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-subtle);
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .user-table tbody tr {
        transition: background 0.2s ease;
    }
    .user-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.06);
    }
    .user-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Custom Checkbox */
    .custom-chk {
        width: 18px;
        height: 18px;
        accent-color: var(--primary);
        cursor: pointer;
        border-radius: 4px;
    }

    /* User Profile Avatar & Info */
    .user-profile-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #a78bfa);
        color: #ffffff;
        font-weight: 800;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        position: relative;
    }
    .user-name {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.92rem;
        line-height: 1.2;
    }
    .user-email {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .member-code-badge {
        font-family: monospace;
        font-size: 0.78rem;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(99, 102, 241, 0.12);
        color: var(--primary-light);
        border: 1px solid rgba(99, 102, 241, 0.25);
        font-weight: 600;
    }

    /* Role Badges */
    .badge-role {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        letter-spacing: 0.3px;
    }
    .role-student { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
    .role-faculty { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .role-staff { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }
    .role-admin { background: rgba(244, 63, 94, 0.15); color: #fb7185; border: 1px solid rgba(244, 63, 94, 0.3); }

    /* Approval Status Badges */
    .badge-app-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-approved { background: rgba(16, 185, 129, 0.18); color: #34d399; }
    .status-pending  { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }
    .status-rejected { background: rgba(239, 68, 68, 0.18); color: #f87171; }

    /* Active Indicator */
    .active-dot-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .active-dot-indicator.is-active { color: #22c55e; }
    .active-dot-indicator.is-inactive { color: #ef4444; }
    .dot-pulse {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .is-active .dot-pulse { background: #22c55e; box-shadow: 0 0 8px #22c55e; }
    .is-inactive .dot-pulse { background: #ef4444; }

    /* Quick Action Buttons & Dropdown */
    .action-btn-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .btn-table-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.2s ease;
        border: none;
        text-decoration: none;
    }
    .btn-table-icon.view { background: rgba(99, 102, 241, 0.14); color: var(--primary-light); }
    .btn-table-icon.view:hover { background: var(--primary); color: white; transform: translateY(-1px); }
    .btn-table-icon.dash { background: rgba(16, 185, 129, 0.14); color: var(--success); }
    .btn-table-icon.dash:hover { background: var(--success); color: white; transform: translateY(-1px); }
    .btn-table-icon.edit { background: rgba(168, 85, 247, 0.14); color: #a855f7; }
    .btn-table-icon.edit:hover { background: #a855f7; color: white; transform: translateY(-1px); }
    .btn-table-icon.more { background: var(--bg-input); color: var(--text-muted); border: 1px solid var(--border-subtle); }
    .btn-table-icon.more:hover { background: var(--bg-card-hover); color: var(--text-primary); }

    /* Dropdown Styling */
    .action-dropdown {
        position: relative;
    }
    .action-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        background: var(--bg-sidebar);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        min-width: 180px;
        z-index: 100;
        overflow: hidden;
        box-shadow: var(--shadow-card);
        padding: 6px 0;
        backdrop-filter: blur(20px);
        animation: fadeIn 0.2s ease;
    }
    .action-dropdown-menu.open { display: block; }
    .action-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 16px;
        color: var(--text-secondary);
        font-size: 0.83rem;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        transition: all 0.15s ease;
    }
    .action-dropdown-item:hover {
        background: var(--bg-glass);
        color: var(--text-primary);
    }
    .action-dropdown-item.danger { color: var(--danger); }
    .action-dropdown-item.danger:hover { background: rgba(239, 68, 68, 0.12); }
    .dropdown-divider-line {
        border-top: 1px solid var(--border-subtle);
        margin: 4px 0;
    }

    /* Custom Pagination Theme */
    .pagination-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 24px;
        padding-top: 18px;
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
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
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
    <div class="user-header-banner">
        <div class="header-title-group">
            <div class="header-icon-box">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h2>User Directory & Accounts</h2>
                <p>Manage system members, approval requests, roles, and security credentials.</p>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.users.create') }}" class="btn-action-primary">
                <i class="bi bi-person-plus-fill"></i> Add New User
            </a>
            <a href="{{ route('admin.users.pending') }}" class="btn-action-secondary">
                <i class="bi bi-hourglass-split"></i> Pending Approvals
                @if($stats['pending_count'] > 0)
                    <span class="pulse-badge">{{ $stats['pending_count'] }}</span>
                @endif
            </a>
            <a href="{{ route('admin.users.export', 'csv') }}" class="btn-action-secondary" title="Export users list to CSV">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="user-stats-grid">
        <div class="user-stat-card">
            <div class="user-stat-info">
                <div class="val">{{ number_format($stats['total_users']) }}</div>
                <div class="lbl">Total Users</div>
            </div>
            <div class="user-stat-icon total">
                <i class="bi bi-people"></i>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-info">
                <div class="val" style="color:var(--warning);">{{ number_format($stats['pending_count']) }}</div>
                <div class="lbl">Pending Approvals</div>
            </div>
            <div class="user-stat-icon pending">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-info">
                <div class="val" style="color:var(--success);">{{ number_format($stats['approved_count']) }}</div>
                <div class="lbl">Approved</div>
            </div>
            <div class="user-stat-icon approved">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-info">
                <div class="val" style="color:var(--danger);">{{ number_format($stats['rejected_count']) }}</div>
                <div class="lbl">Rejected</div>
            </div>
            <div class="user-stat-icon rejected">
                <i class="bi bi-x-circle"></i>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-info">
                <div class="val" style="color:#a855f7;">{{ number_format($stats['active_count']) }}</div>
                <div class="lbl">Active Accounts</div>
            </div>
            <div class="user-stat-icon active">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>

    {{-- Search & Filter Section --}}
    <div class="search-filter-card">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="search-filter-grid">
                <div>
                    <label class="filter-group-label">Search Query</label>
                    <div class="filter-input-wrap">
                        <i class="bi bi-search filter-input-icon"></i>
                        <input type="text" name="search" class="custom-filter-input" placeholder="Search by name, email, phone, or Member ID..." value="{{ request('search') }}">
                    </div>
                </div>

                <div>
                    <label class="filter-group-label">Approval Status</label>
                    <select name="status" class="custom-filter-select">
                        <option value="">All Statuses</option>
                        <option value="approved" {{ request('status')==='approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending"  {{ request('status')==='pending'  ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ request('status')==='rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="filter-group-label">System Role</label>
                    <select name="role" class="custom-filter-select">
                        <option value="">All Roles</option>
                        <option value="student" {{ request('role')==='student' ? 'selected' : '' }}>Student</option>
                        <option value="faculty" {{ request('role')==='faculty' ? 'selected' : '' }}>Faculty</option>
                        <option value="staff"   {{ request('role')==='staff'   ? 'selected' : '' }}>Staff</option>
                        <option value="admin"   {{ request('role')==='admin'   ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div>
                    <label class="filter-group-label">Show Per Page</label>
                    <select name="per_page" class="custom-filter-select" onchange="this.form.submit()">
                        <option value="5"   {{ request('per_page') == '5'   ? 'selected' : '' }}>5 per page</option>
                        <option value="10"  {{ request('per_page', '10') == '10'  ? 'selected' : '' }}>10 per page</option>
                        <option value="25"  {{ request('per_page') == '25'  ? 'selected' : '' }}>25 per page</option>
                        <option value="50"  {{ request('per_page') == '50'  ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-filter-submit">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    @if(request()->hasAny(['search','status','role','per_page']))
                    <a href="{{ route('admin.users.index') }}" class="btn-filter-reset" title="Clear Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Table Container --}}
    <div class="table-card">

        {{-- Meta & Bulk Action Bar --}}
        <div class="table-meta-bar">
            <div class="table-meta-title">
                <i class="bi bi-list-stars" style="color:var(--primary-light);"></i> Registered Users List
            </div>
            <div class="table-meta-count">
                Showing <strong style="color:var(--text-primary);">{{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}</strong> of <strong style="color:var(--text-primary);">{{ $users->total() }}</strong> users
            </div>
        </div>

        {{-- Bulk Action Float Bar --}}
        <div class="bulk-action-banner" id="bulkBar">
            <div class="bulk-count-badge">
                <i class="bi bi-check2-square fs-5"></i>
                <span id="selectedCount">0 selected</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.users.bulk-approve') }}" method="POST" id="bulkApproveForm" class="d-inline">
                    @csrf
                    <div id="bulkApproveIds"></div>
                    <button type="submit" class="btn btn-sm" style="background:rgba(16,185,129,0.2);color:#10b981;border:1px solid rgba(16,185,129,0.3);font-weight:600;border-radius:6px;padding:6px 14px;">
                        <i class="bi bi-check-lg me-1"></i> Approve Selected
                    </button>
                </form>
                <form action="{{ route('admin.users.bulk-delete') }}" method="POST" id="bulkDeleteForm" class="d-inline"
                      onsubmit="return confirm('Delete all selected users? This action cannot be undone.')">
                    @csrf
                    <div id="bulkDeleteIds"></div>
                    <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.2);color:#ef4444;border:1px solid rgba(239,68,68,0.3);font-weight:600;border-radius:6px;padding:6px 14px;">
                        <i class="bi bi-trash me-1"></i> Delete Selected
                    </button>
                </form>
            </div>
        </div>

        {{-- Main Data Table --}}
        <div class="user-table-wrapper">
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th style="width:40px; text-align:center;"><input type="checkbox" id="selectAll" class="custom-chk"></th>
                            <th>Member ID</th>
                            <th>User Profile</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Approval Status</th>
                            <th>Active Status</th>
                            <th>Joined Date</th>
                            <th style="width:130px; text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td style="text-align:center;">
                                <input type="checkbox" class="user-checkbox custom-chk" value="{{ $user->id }}">
                            </td>
                            <td>
                                <span class="member-code-badge"><i class="bi bi-person-vcard me-1"></i>{{ $user->formatted_member_id }}</span>
                            </td>
                            <td>
                                <div class="user-profile-cell">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="color:var(--text-secondary);">
                                {{ $user->phone ?? '—' }}
                            </td>
                            <td>
                                @foreach ($user->roles as $role)
                                    @php
                                        $rName = strtolower($role->name);
                                        $roleClass = match($rName) {
                                            'student' => 'role-student',
                                            'faculty' => 'role-faculty',
                                            'staff'   => 'role-staff',
                                            'admin'   => 'role-admin',
                                            default   => 'role-student',
                                        };
                                    @endphp
                                    <span class="badge-role {{ $roleClass }}">
                                        <i class="bi bi-shield-check"></i> {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                                @if($user->roles->isEmpty())
                                    <span style="color:var(--text-muted);font-size:0.8rem;">None</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->approval_status === 'approved')
                                    <span class="badge-app-status status-approved">
                                        <i class="bi bi-check-circle-fill"></i> Approved
                                    </span>
                                @elseif ($user->approval_status === 'pending')
                                    <span class="badge-app-status status-pending">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @else
                                    <span class="badge-app-status status-rejected">
                                        <i class="bi bi-x-circle-fill"></i> Rejected
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_active ?? true)
                                    <span class="active-dot-indicator is-active">
                                        <span class="dot-pulse"></span> Active
                                    </span>
                                @else
                                    <span class="active-dot-indicator is-inactive">
                                        <span class="dot-pulse"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td style="color:var(--text-muted);font-size:0.84rem;">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td>
                                <div class="action-btn-group justify-content-end">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn-table-icon view" title="View Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('admin.users.dashboard', $user) }}" class="btn-table-icon dash" title="User Dashboard View">
                                        <i class="bi bi-speedometer2"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-table-icon edit" title="Edit User">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    {{-- Actions Dropdown --}}
                                    <div class="action-dropdown">
                                        <button type="button" class="btn-table-icon more" onclick="toggleDropdown(this)" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <div class="action-dropdown-menu">
                                            {{-- Activate / Deactivate --}}
                                            @if($user->is_active ?? true)
                                            <form action="{{ route('admin.users.deactivate', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="action-dropdown-item">
                                                    <i class="bi bi-pause-circle" style="color:var(--warning);"></i> Deactivate Account
                                                </button>
                                            </form>
                                            @else
                                            <form action="{{ route('admin.users.activate', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="action-dropdown-item" style="color:var(--success);">
                                                    <i class="bi bi-play-circle"></i> Activate Account
                                                </button>
                                            </form>
                                            @endif

                                            {{-- Approve --}}
                                            @if($user->approval_status === 'pending')
                                            <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="action-dropdown-item" style="color:var(--success);">
                                                    <i class="bi bi-check-circle"></i> Approve Registration
                                                </button>
                                            </form>
                                            @endif

                                            {{-- Reset Password --}}
                                            <a href="{{ route('admin.users.edit', $user) }}#resetPwdModal" class="action-dropdown-item">
                                                <i class="bi bi-key" style="color:var(--primary-light);"></i> Reset Password
                                            </a>

                                            <div class="dropdown-divider-line"></div>

                                            {{-- Delete --}}
                                            @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-dropdown-item danger">
                                                    <i class="bi bi-trash"></i> Delete User
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div style="color:var(--text-muted); opacity: 0.6;">
                                    <i class="bi bi-people" style="font-size:48px;"></i>
                                    <p class="mt-2 fw-semibold" style="font-size: 1rem;">No users match your criteria</p>
                                    @if(request()->hasAny(['search','status','role']))
                                        <a href="{{ route('admin.users.index') }}" class="btn-action-secondary mt-2">
                                            <i class="bi bi-x-circle"></i> Reset All Filters
                                        </a>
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
                Showing <strong>{{ $users->firstItem() ?? 0 }}</strong> to <strong>{{ $users->lastItem() ?? 0 }}</strong> of <strong>{{ $users->total() }}</strong> users
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

@section('extra-js')
<script>
    // Select-all checkbox
    const selectAll = document.getElementById('selectAll');
    const checkboxes = () => document.querySelectorAll('.user-checkbox');
    const bulkBar = document.getElementById('bulkBar');
    const selectedCount = document.getElementById('selectedCount');
    const bulkApproveIds = document.getElementById('bulkApproveIds');
    const bulkDeleteIds = document.getElementById('bulkDeleteIds');

    function updateBulkBar() {
        const selected = [...checkboxes()].filter(c => c.checked);
        if (selected.length > 0) {
            bulkBar.classList.add('visible');
            selectedCount.textContent = selected.length + (selected.length === 1 ? ' user selected' : ' users selected');
            bulkApproveIds.innerHTML = selected.map(c => `<input type="hidden" name="user_ids[]" value="${c.value}">`).join('');
            bulkDeleteIds.innerHTML  = selected.map(c => `<input type="hidden" name="user_ids[]" value="${c.value}">`).join('');
        } else {
            bulkBar.classList.remove('visible');
        }
        if (selectAll) {
            selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes().length;
            selectAll.checked = selected.length === checkboxes().length && checkboxes().length > 0;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes().forEach(c => c.checked = this.checked);
            updateBulkBar();
        });
    }

    document.querySelectorAll('.user-checkbox').forEach(c => {
        c.addEventListener('change', updateBulkBar);
    });

    // Action dropdown toggles
    function toggleDropdown(btn) {
        const menu = btn.nextElementSibling;
        const isOpen = menu.classList.contains('open');
        document.querySelectorAll('.action-dropdown-menu.open').forEach(m => m.classList.remove('open'));
        if (!isOpen) menu.classList.add('open');
    }

    // Close dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown-menu.open').forEach(m => m.classList.remove('open'));
        }
    });

    // Auto-open reset password modal from edit page link if applicable
    if (window.location.hash === '#resetPwdModal') {
        const modal = document.getElementById('resetPwdModal');
        if (modal) modal.classList.add('show');
    }
</script>
@endsection
