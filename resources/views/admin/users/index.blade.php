@extends('layouts.app')

@section('page-title', 'User Management')

@section('extra-css')
<style>
    .search-box {
        background: var(--glass);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: 2fr repeat(3, 1fr) auto;
        gap: 12px;
        align-items: end;
    }

    @media(max-width:768px){ .filters-grid { grid-template-columns: 1fr; } }

    .filter-input {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: #e0e0e0;
        padding: 10px 14px;
        border-radius: 8px;
        width: 100%;
        transition: all 0.3s ease;
    }

    .filter-input:focus {
        background: rgba(255,255,255,0.08);
        border-color: var(--primary);
        outline: none;
    }

    .filter-input::placeholder { color: #5a5a7a; }
    .filter-input option { background: #1a1f2e; color: #e0e0e0; }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .action-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 16px;
    }

    .member-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #a78bfa);
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: 13px;
        flex-shrink: 0;
    }

    .bulk-bar {
        display: none;
        background: rgba(102,126,234,0.12);
        border: 1px solid rgba(102,126,234,0.3);
        border-radius: 10px;
        padding: 12px 16px;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .bulk-bar.visible { display: flex; flex-wrap: wrap; }

    .action-dropdown {
        position: relative;
    }
    .action-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 4px);
        background: var(--card-bg);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 10px;
        min-width: 170px;
        z-index: 100;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }
    .action-dropdown-menu.open { display: block; }
    .action-dropdown-item {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 16px; color: #c0c0e0; font-size: 13px;
        text-decoration: none; cursor: pointer; border: none;
        background: none; width: 100%; text-align: left;
        transition: background 0.2s ease;
    }
    .action-dropdown-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
    .action-dropdown-item.danger { color: #ef4444; }
    .action-dropdown-item.danger:hover { background: rgba(239,68,68,0.12); }

    .table-user-name { font-weight: 600; color: #e0e0e0; }
    .table-email { font-size: 12px; color: #7a7a9a; }
</style>
@endsection

@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <i class="bi bi-people" style="font-size:22px;color:var(--primary);"></i>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <i class="bi bi-hourglass-split" style="font-size:22px;color:#eab308;"></i>
        <div class="stat-value">{{ $stats['pending_count'] }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <i class="bi bi-check-circle" style="font-size:22px;color:#22c55e;"></i>
        <div class="stat-value">{{ $stats['approved_count'] }}</div>
        <div class="stat-label">Approved</div>
    </div>
    <div class="stat-card">
        <i class="bi bi-x-circle" style="font-size:22px;color:#ef4444;"></i>
        <div class="stat-value">{{ $stats['rejected_count'] }}</div>
        <div class="stat-label">Rejected</div>
    </div>
    <div class="stat-card">
        <i class="bi bi-circle-fill" style="font-size:22px;color:#a855f7;"></i>
        <div class="stat-value">{{ $stats['active_count'] }}</div>
        <div class="stat-label">Active</div>
    </div>
</div>

{{-- Search & Filters --}}
<div class="search-box">
    <form method="GET" action="{{ route('admin.users.index') }}">
        <div class="filters-grid">
            <div>
                <label style="color:#8a8aaa;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">SEARCH</label>
                <input type="text" name="search" class="filter-input" placeholder="Name, email, phone, member ID…" value="{{ request('search') }}">
            </div>
            <div>
                <label style="color:#8a8aaa;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">STATUS</label>
                <select name="status" class="filter-input">
                    <option value="">All Statuses</option>
                    <option value="approved" {{ request('status')==='approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending"  {{ request('status')==='pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status')==='rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label style="color:#8a8aaa;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ROLE</label>
                <select name="role" class="filter-input">
                    <option value="">All Roles</option>
                    <option value="student" {{ request('role')==='student' ? 'selected' : '' }}>Student</option>
                    <option value="faculty" {{ request('role')==='faculty' ? 'selected' : '' }}>Faculty</option>
                    <option value="staff"   {{ request('role')==='staff'   ? 'selected' : '' }}>Staff</option>
                    <option value="admin"   {{ request('role')==='admin'   ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary w-100" style="white-space:nowrap;">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search','status','role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" title="Clear filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
    </form>
</div>

<div class="content-card">

    {{-- Action Bar --}}
    <div class="action-bar">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add User
        </a>
        <a href="{{ route('admin.users.pending') }}" class="btn btn-secondary">
            <i class="bi bi-hourglass-split me-1"></i> Pending Approvals
            @if($stats['pending_count'] > 0)
                <span class="badge" style="background:rgba(234,179,8,0.3);color:#eab308;border-radius:50%;padding:3px 7px;font-size:11px;">{{ $stats['pending_count'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.users.export', 'csv') }}" class="btn btn-secondary">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <div style="margin-left:auto;color:#5a5a7a;font-size:13px;">
            Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
        </div>
    </div>

    {{-- Bulk Action Bar --}}
    <div class="bulk-bar" id="bulkBar">
        <i class="bi bi-check2-square" style="color:var(--primary);"></i>
        <span id="selectedCount" style="color:#c0c0e0;font-size:13px;">0 selected</span>
        <form action="{{ route('admin.users.bulk-approve') }}" method="POST" id="bulkApproveForm" class="d-inline">
            @csrf
            <div id="bulkApproveIds"></div>
            <button type="submit" class="btn btn-sm" style="background:rgba(34,197,94,0.2);color:#22c55e;border-radius:6px;">
                <i class="bi bi-check-lg me-1"></i> Approve Selected
            </button>
        </form>
        <form action="{{ route('admin.users.bulk-delete') }}" method="POST" id="bulkDeleteForm" class="d-inline"
              onsubmit="return confirm('Delete all selected users? This cannot be undone.')">
            @csrf
            <div id="bulkDeleteIds"></div>
            <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.2);color:#ef4444;border-radius:6px;">
                <i class="bi bi-trash me-1"></i> Delete Selected
            </button>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px;"><input type="checkbox" id="selectAll"></th>
                    <th>Member ID</th>
                    <th>User</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Active</th>
                    <th>Joined</th>
                    <th style="width:120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td><input type="checkbox" class="user-checkbox" value="{{ $user->id }}"></td>
                    <td><code style="color:#a78bfa;font-size:12px;">{{ $user->member_id ?? 'N/A' }}</code></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="member-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <div>
                                <div class="table-user-name">{{ $user->name }}</div>
                                <div class="table-email">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:#a0a0c0;">{{ $user->phone ?? '—' }}</td>
                    <td>
                        @foreach ($user->roles as $role)
                            <span class="badge badge-info">{{ ucfirst($role->name) }}</span>
                        @endforeach
                        @if($user->roles->isEmpty())
                            <span style="color:#5a5a7a;font-size:12px;">None</span>
                        @endif
                    </td>
                    <td>
                        @if ($user->approval_status === 'approved')
                            <span class="badge badge-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                        @elseif ($user->approval_status === 'pending')
                            <span class="badge badge-warning"><i class="bi bi-hourglass me-1"></i>Pending</span>
                        @else
                            <span class="badge badge-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active ?? true)
                            <span style="color:#22c55e;font-size:12px;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Active</span>
                        @else
                            <span style="color:#ef4444;font-size:12px;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Inactive</span>
                        @endif
                    </td>
                    <td style="color:#7a7a9a;font-size:13px;">{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm" title="View"
                               style="background:rgba(102,126,234,0.15);color:var(--primary);border-radius:6px;padding:5px 9px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.dashboard', $user) }}" class="btn btn-sm" title="View Dashboard"
                               style="background:rgba(34,197,94,0.15);color:#22c55e;border-radius:6px;padding:5px 9px;">
                                <i class="bi bi-display"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm" title="Edit"
                               style="background:rgba(168,85,247,0.15);color:#a855f7;border-radius:6px;padding:5px 9px;">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- More actions dropdown --}}
                            <div class="action-dropdown">
                                <button type="button" onclick="toggleDropdown(this)"
                                        style="background:rgba(255,255,255,0.07);color:#a0a0c0;border:1px solid rgba(255,255,255,0.1);border-radius:6px;padding:5px 9px;cursor:pointer;">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="action-dropdown-menu">
                                    {{-- Activate / Deactivate --}}
                                    @if($user->is_active ?? true)
                                    <form action="{{ route('admin.users.deactivate', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="action-dropdown-item">
                                            <i class="bi bi-pause-circle"></i> Deactivate
                                        </button>
                                    </form>
                                    @else
                                    <form action="{{ route('admin.users.activate', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="action-dropdown-item" style="color:#22c55e;">
                                            <i class="bi bi-play-circle"></i> Activate
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Approve / Reject --}}
                                    @if($user->approval_status === 'pending')
                                    <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="action-dropdown-item" style="color:#22c55e;">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Reset Password --}}
                                    <a href="{{ route('admin.users.edit', $user) }}#resetPwdModal" class="action-dropdown-item">
                                        <i class="bi bi-key"></i> Reset Password
                                    </a>

                                    <hr style="border-color:rgba(255,255,255,0.07);margin:4px 0;">

                                    {{-- Delete --}}
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                          onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-dropdown-item danger">
                                            <i class="bi bi-trash"></i> Delete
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
                        <i class="bi bi-people" style="font-size:40px;opacity:0.2;"></i>
                        <p class="mt-2" style="color:#5a5a7a;">No users found matching your filters</p>
                        @if(request()->hasAny(['search','status','role']))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary mt-1">Clear Filters</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $users->links() }}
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
            selectedCount.textContent = selected.length + ' selected';
            // Sync IDs into bulk forms
            bulkApproveIds.innerHTML = selected.map(c => `<input type="hidden" name="user_ids[]" value="${c.value}">`).join('');
            bulkDeleteIds.innerHTML  = selected.map(c => `<input type="hidden" name="user_ids[]" value="${c.value}">`).join('');
        } else {
            bulkBar.classList.remove('visible');
        }
        selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes().length;
        selectAll.checked = selected.length === checkboxes().length && checkboxes().length > 0;
    }

    selectAll.addEventListener('change', function () {
        checkboxes().forEach(c => c.checked = this.checked);
        updateBulkBar();
    });

    document.querySelectorAll('.user-checkbox').forEach(c => {
        c.addEventListener('change', updateBulkBar);
    });

    // Action dropdown toggles
    function toggleDropdown(btn) {
        const menu = btn.nextElementSibling;
        const isOpen = menu.classList.contains('open');
        // close all open dropdowns first
        document.querySelectorAll('.action-dropdown-menu.open').forEach(m => m.classList.remove('open'));
        if (!isOpen) menu.classList.add('open');
    }

    // Close dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown-menu.open').forEach(m => m.classList.remove('open'));
        }
    });

    // Auto-open reset password modal from edit page link
    if (window.location.hash === '#resetPwdModal') {
        const modal = document.getElementById('resetPwdModal');
        if (modal) modal.classList.add('show');
    }
</script>
@endsection
