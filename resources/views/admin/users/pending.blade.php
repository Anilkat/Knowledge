@extends('layouts.app')
@section('title', 'Pending User Approvals')

@section('content')
<style>
    .pending-header-banner {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: var(--radius, 16px);
        padding: 24px 28px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .pending-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #f59e0b, var(--primary, #4f46e5), #10b981);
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
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(99, 102, 241, 0.12));
        border: 1px solid rgba(245, 158, 11, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #d97706;
    }
    .header-title-group h2 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        letter-spacing: -0.4px;
        color: var(--text-primary, #1e293b);
    }
    .header-title-group p {
        font-size: 0.85rem;
        color: var(--text-muted, #64748b);
        margin: 0;
    }
    .stat-card-modern {
        background: var(--bg-card, #ffffff);
        border-radius: var(--radius, 16px);
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        border: 1px solid var(--border-subtle, #e2e8f0);
        padding: 22px 24px;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .top-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .icon-yellow { background-color: #fef3c7; color: #d97706; }
    .icon-green { background-color: #dcfce7; color: #16a34a; }
    .icon-red { background-color: #fee2e2; color: #dc2626; }
    
    .stat-title { font-size: 0.78rem; color: var(--text-muted, #64748b); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
    .stat-number { font-size: 1.85rem; font-weight: 800; color: var(--text-primary, #1e293b); line-height: 1.2; }
    
    .table-card {
        background: var(--bg-card, #ffffff);
        border-radius: var(--radius, 16px);
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        padding: 24px;
        border: 1px solid var(--border-subtle, #e2e8f0);
    }
    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern th {
        font-size: 0.75rem;
        color: var(--text-muted, #64748b);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 2px solid var(--border-subtle, #e2e8f0);
        background: #f8fafc;
    }
    .table-modern th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .table-modern th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
    .table-modern td {
        padding: 16px;
        font-size: 0.88rem;
        color: var(--text-primary, #1e293b);
        border-bottom: 1px solid var(--border-subtle, #e2e8f0);
        vertical-align: middle;
    }
    .table-modern tr:hover td {
        background-color: #f8fafc;
    }
    .avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.95rem;
    }
    .btn-approve-glow {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 0.82rem;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.25);
        transition: all 0.2s ease;
    }
    .btn-approve-glow:hover {
        background: linear-gradient(135deg, #059669, #047857);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        transform: translateY(-1px);
    }
    .btn-reject-glow {
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fee2e2;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.82rem;
        transition: all 0.2s ease;
    }
    .btn-reject-glow:hover {
        background: #fee2e2;
        color: #991b1b;
        border-color: #fca5a5;
    }
</style>

<!-- Page Header Banner -->
<div class="pending-header-banner">
    <div class="header-title-group">
        <div class="header-icon-box">
            <i class="bi bi-person-check"></i>
        </div>
        <div>
            <h2>Pending User Approvals</h2>
            <!-- <p>Review and verify registration requests for new members</p> -->
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-people me-1"></i> All Users
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <!-- Pending -->
    <div class="col-md-4">
        <div class="stat-card-modern d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Pending Approvals</div>
                <div class="stat-number text-warning">{{ number_format($stats['pending_count']) }}</div>
            </div>
            <div class="top-stat-icon icon-yellow">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
    <!-- Approved -->
    <div class="col-md-4">
        <div class="stat-card-modern d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Approved Members</div>
                <div class="stat-number text-success">{{ number_format($stats['approved_count']) }}</div>
            </div>
            <div class="top-stat-icon icon-green">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
    <!-- Rejected -->
    <div class="col-md-4">
        <div class="stat-card-modern d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Rejected Registrations</div>
                <div class="stat-number text-danger">{{ number_format($stats['rejected_count']) }}</div>
            </div>
            <div class="top-stat-icon icon-red">
                <i class="bi bi-x-circle-fill"></i>
            </div>
        </div>
    </div>
</div>

@if ($pendingUsers->count() > 0)
    <!-- Main Content Table Card -->
    <div class="table-card">
        <form action="{{ route('admin.users.bulk-approve') }}" method="POST" id="bulkApproveForm">
            @csrf
            
            <!-- Bulk Action Header Toolbar -->
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark" style="font-size: 0.95rem;">
                        <i class="bi bi-list-check text-indigo me-1"></i> Registration Queue
                    </span>
                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                        {{ $pendingUsers->total() }} Waiting
                    </span>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-sm btn-success fw-bold rounded-pill px-3 shadow-sm" style="display: none;" id="bulkApproveBtn">
                        <i class="bi bi-check-all me-1"></i> Approve Selected (<span id="selectedCount">0</span>)
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAll" class="form-check-input" style="cursor: pointer;">
                            </th>
                            <th>Applicant Member</th>
                            <th>Email & Contact</th>
                            <th>Registration Date</th>
                            <th class="text-center">Approval Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingUsers as $user)
                            @php
                                $initials = collect(explode(' ', $user->name))->map(fn($s) => strtoupper(substr($s, 0, 1)))->take(2)->join('');
                                $userCode = $user->member_id ?: 'MEM' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="user-checkbox form-check-input" style="cursor: pointer;">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle" style="background-color: #e0e7ff; color: #4f46e5;">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $user) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                                {{ $user->name }}
                                            </a>
                                            <div class="d-flex align-items-center gap-2 mt-1">
                                                <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem;">{{ $userCode }}</span>
                                                <span class="badge bg-warning-subtle text-warning rounded-pill" style="font-size: 0.7rem;">Pending</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $user->email }}</div>
                                    @if($user->phone)
                                        <div class="text-secondary small"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark fw-semibold" style="font-size: 0.85rem;">{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="text-secondary small">{{ $user->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <!-- Inline Approve Form -->
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-approve-glow d-inline-flex align-items-center gap-1" title="Approve Registration">
                                                <i class="bi bi-check-lg"></i> Approve
                                            </button>
                                        </form>

                                        <!-- Reject Modal Trigger -->
                                        <button type="button" class="btn-reject-glow d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $user->id }}" title="Reject Registration">
                                            <i class="bi bi-x-lg"></i> Reject
                                        </button>

                                        <!-- Details Button -->
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light border text-secondary rounded-2 px-2 py-1" title="View Full Application">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-secondary small">
                    Showing {{ $pendingUsers->firstItem() ?? 0 }} to {{ $pendingUsers->lastItem() ?? 0 }} of {{ $pendingUsers->total() }} pending applicants
                </div>
                <div>
                    {{ $pendingUsers->links() }}
                </div>
            </div>
        </form>
    </div>
@else
    <!-- Celebration / Empty State Card -->
    <div class="table-card text-center py-5">
        <div class="avatar-circle mx-auto mb-3" style="width: 70px; height: 70px; background: #dcfce7; color: #16a34a; font-size: 2rem;">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <!-- <h4 class="fw-bold text-dark mb-1">Queue Clear!</h4> -->
        <p class="text-secondary mb-3" style="max-width: 420px; margin: 0 auto;">There are currently no pending registration requests.</p>
        <a href="{{ route('admin.users.index') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-people me-1"></i> Manage Active Members
        </a>
    </div>
@endif

@if ($pendingUsers->count() > 0)
    <!-- Rejection Modals -->
    @foreach ($pendingUsers as $user)
        <div class="modal fade" id="rejectModal{{ $user->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $user->id }}" aria-hidden="true" style="backdrop-filter: blur(6px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; background: #ffffff;">
                    <div class="modal-header border-bottom p-4">
                        <h5 class="modal-title fw-bold text-dark" id="rejectModalLabel{{ $user->id }}">
                            <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Reject User Registration
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.users.reject', $user) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light mb-3 border">
                                <div class="avatar-circle" style="background: #fee2e2; color: #dc2626;">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <strong class="d-block text-dark">{{ $user->name }}</strong>
                                    <span class="text-secondary small">{{ $user->email }}</span>
                                </div>
                            </div>

                            <label class="form-label small fw-bold text-dark mb-1">Reason for Rejection (Optional)</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Provide reason for rejecting this registration request..." style="border-radius: 10px; background: #f8fafc; border: 1px solid #cbd5e1; font-size: 0.88rem;"></textarea>
                        </div>
                        <div class="modal-footer border-top p-3">
                            <button type="button" class="btn btn-sm btn-light fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-danger fw-bold px-4" style="border-radius: 8px;">Reject Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkApproveBtn = document.getElementById('bulkApproveBtn');
        const selectedCount = document.getElementById('selectedCount');

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkButton();
            });
        }

        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkButton);
        });

        function updateBulkButton() {
            const checkedBoxes = Array.from(userCheckboxes).filter(cb => cb.checked);
            const count = checkedBoxes.length;
            
            if (selectedCount) selectedCount.innerText = count;
            if (bulkApproveBtn) {
                bulkApproveBtn.style.display = count > 0 ? 'inline-block' : 'none';
            }
        }
    });
</script>
@endsection
