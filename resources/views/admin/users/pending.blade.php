@extends('layouts.app')
@section('title', 'Pending User Approvals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 style="font-weight: 700; color: #f1f5f9; margin: 0;">User Approvals</h1>
        <p style="color: #94a3b8; margin: 5px 0 0 0;">Review and approve new member registrations</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-people"></i> All Users
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="glass-card" style="border-left: 4px solid #fbbf24;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #94a3b8; font-size: 0.85rem;">Pending Approval</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: #fbbf24;">{{ $stats['pending_count'] }}</div>
                    </div>
                    <div style="font-size: 2rem; color: #fbbf24; opacity: 0.5;"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card" style="border-left: 4px solid #22c55e;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #94a3b8; font-size: 0.85rem;">Approved</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: #22c55e;">{{ $stats['approved_count'] }}</div>
                    </div>
                    <div style="font-size: 2rem; color: #22c55e; opacity: 0.5;"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card" style="border-left: 4px solid #ef4444;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="color: #94a3b8; font-size: 0.85rem;">Rejected</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: #ef4444;">{{ $stats['rejected_count'] }}</div>
                    </div>
                    <div style="font-size: 2rem; color: #ef4444; opacity: 0.5;"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($pendingUsers->count() > 0)
    <!-- Pending Users Table -->
    <div class="glass-card">
        <div class="card-body">
            <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-person-check"></i> Pending Users</h5>
            
            <form action="{{ route('admin.users.bulk-approve') }}" method="POST" id="bulkApproveForm">
                @csrf
                <div style="margin-bottom: 15px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-sm btn-success" style="display: none;" id="bulkApproveBtn">
                        <i class="bi bi-check-all"></i> Approve Selected
                    </button>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid rgba(148, 163, 184, 0.2);">
                                <th style="padding: 12px; text-align: left; width: 40px;">
                                    <input type="checkbox" id="selectAll" style="cursor: pointer;">
                                </th>
                                <th style="padding: 12px; text-align: left; color: #94a3b8; font-weight: 600; font-size: 0.85rem;">Name</th>
                                <th style="padding: 12px; text-align: left; color: #94a3b8; font-weight: 600; font-size: 0.85rem;">Email</th>
                                <th style="padding: 12px; text-align: left; color: #94a3b8; font-weight: 600; font-size: 0.85rem;">Registered</th>
                                <th style="padding: 12px; text-align: center; color: #94a3b8; font-weight: 600; font-size: 0.85rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingUsers as $user)
                                <tr style="border-bottom: 1px solid rgba(148, 163, 184, 0.1);">
                                    <td style="padding: 12px;">
                                        <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="user-checkbox" style="cursor: pointer;">
                                    </td>
                                    <td style="padding: 12px; color: #e2e8f0;">
                                        <a href="{{ route('admin.users.show', $user) }}" style="color: #6366f1; text-decoration: none;">
                                            {{ $user->name }}
                                        </a>
                                    </td>
                                    <td style="padding: 12px; color: #cbd5e1;">{{ $user->email }}</td>
                                    <td style="padding: 12px; color: #cbd5e1; font-size: 0.85rem;">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td style="padding: 12px; text-align: center; display: flex; gap: 8px; justify-content: center;">
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Approve" style="padding: 5px 10px; font-size: 0.8rem;">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-danger" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $user->id }}" style="padding: 5px 10px; font-size: 0.8rem;">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="background-color: rgba(15, 15, 26, 0.95); border: 1px solid rgba(99, 102, 241, 0.3);">
                                            <div class="modal-header" style="border-bottom: 1px solid rgba(99, 102, 241, 0.3);">
                                                <h5 class="modal-title" style="color: #f1f5f9;">Reject User Registration</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1);"></button>
                                            </div>
                                            <form action="{{ route('admin.users.reject', $user) }}" method="POST">
                                                @csrf
                                                <div class="modal-body" style="padding: 20px;">
                                                    <p style="color: #cbd5e1; margin-bottom: 15px;">
                                                        Are you sure you want to reject <strong style="color: #e2e8f0;">{{ $user->name }}</strong>'s registration?
                                                    </p>
                                                    <label style="color: #cbd5e1; display: block; margin-bottom: 8px; font-weight: 500;">Rejection Reason (Optional)</label>
                                                    <textarea name="reason" class="form-control" rows="4" placeholder="Explain why this registration is being rejected..." style="background-color: rgba(255, 255, 255, 0.06); border: 1px solid rgba(99, 102, 241, 0.3); color: #e2e8f0;"></textarea>
                                                </div>
                                                <div class="modal-footer" style="border-top: 1px solid rgba(99, 102, 241, 0.3);">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Reject Registration</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>

            <!-- Pagination -->
            <div style="margin-top: 20px;">
                {{ $pendingUsers->links() }}
            </div>
        </div>
    </div>
@else
    <div class="glass-card">
        <div class="card-body text-center" style="padding: 60px 20px;">
            <div style="font-size: 3rem; margin-bottom: 20px; color: #22c55e;">
                <i class="bi bi-check-circle"></i>
            </div>
            <h5 style="color: #cbd5e1; font-weight: 600; margin-bottom: 10px;">All Set!</h5>
            <p style="color: #94a3b8;">There are no pending user approvals at the moment.</p>
        </div>
    </div>
@endif

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkApproveBtn = document.getElementById('bulkApproveBtn');

        // Select All functionality
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkButton();
            });
        }

        // Update bulk button visibility
        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkButton);
        });

        function updateBulkButton() {
            const anyChecked = Array.from(userCheckboxes).some(cb => cb.checked);
            if (bulkApproveBtn) {
                bulkApproveBtn.style.display = anyChecked ? 'inline-block' : 'none';
            }
        }
    });
</script>
@endsection
