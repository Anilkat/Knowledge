@extends('layouts.app')
@section('title', 'Review User Registration')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 style="font-weight: 700; color: #f1f5f9; margin: 0;">User Registration Review</h1>
        <p style="color: #94a3b8; margin: 5px 0 0 0;">Review and take action on user application</p>
    </div>
    <a href="{{ route('admin.users.pending') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <!-- User Information -->
    <div class="col-lg-8">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-person-circle"></i> User Information</h5>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Full Name</label>
                        <div style="color: #e2e8f0; font-weight: 600; font-size: 1.1rem;">{{ $user->name }}</div>
                    </div>
                    <div>
                        <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Email Address</label>
                        <div style="color: #e2e8f0; font-weight: 600;">{{ $user->email }}</div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Registration Date</label>
                        <div style="color: #e2e8f0;">{{ $user->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                    <div>
                        <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Current Status</label>
                        <div>
                            @if ($user->approval_status === 'pending')
                                <span style="
                                    display: inline-block;
                                    padding: 4px 8px;
                                    border-radius: 4px;
                                    background-color: rgba(251, 191, 36, 0.2);
                                    color: #fbbf24;
                                    font-size: 0.9rem;
                                    font-weight: 600;
                                "><i class="bi bi-hourglass-split"></i> Pending</span>
                            @elseif ($user->approval_status === 'approved')
                                <span style="
                                    display: inline-block;
                                    padding: 4px 8px;
                                    border-radius: 4px;
                                    background-color: rgba(34, 197, 94, 0.2);
                                    color: #86efac;
                                    font-size: 0.9rem;
                                    font-weight: 600;
                                "><i class="bi bi-check-circle"></i> Approved</span>
                            @else
                                <span style="
                                    display: inline-block;
                                    padding: 4px 8px;
                                    border-radius: 4px;
                                    background-color: rgba(239, 68, 68, 0.2);
                                    color: #f87171;
                                    font-size: 0.9rem;
                                    font-weight: 600;
                                "><i class="bi bi-x-circle"></i> Rejected</span>
                            @endif
                        </div>
                    </div>
                </div>

                <hr style="border-color: rgba(148, 163, 184, 0.2); margin: 30px 0;">

                <!-- Additional Information -->
                @if ($user->student)
                    <div style="margin-bottom: 30px;">
                        <h6 style="color: #cbd5e1; font-weight: 700; margin-bottom: 15px;"><i class="bi bi-mortarboard"></i> Student Information</h6>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Student ID</label>
                                <div style="color: #e2e8f0;">{{ $user->student->student_id }}</div>
                            </div>
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Department</label>
                                <div style="color: #e2e8f0;">{{ $user->student->department }}</div>
                            </div>
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Semester</label>
                                <div style="color: #e2e8f0;">{{ $user->student->semester }}</div>
                            </div>
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Faculty</label>
                                <div style="color: #e2e8f0;">{{ $user->student->faculty }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($user->faculty)
                    <div style="margin-bottom: 30px;">
                        <h6 style="color: #cbd5e1; font-weight: 700; margin-bottom: 15px;"><i class="bi bi-person-badge"></i> Faculty Information</h6>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Faculty ID</label>
                                <div style="color: #e2e8f0;">{{ $user->faculty->faculty_id }}</div>
                            </div>
                            <div>
                                <label style="color: #94a3b8; font-size: 0.85rem; display: block; margin-bottom: 5px;">Department</label>
                                <div style="color: #e2e8f0;">{{ $user->faculty->department }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($user->approval_status === 'rejected' && $user->rejection_reason)
                    <hr style="border-color: rgba(148, 163, 184, 0.2); margin: 30px 0;">
                    <div style="background-color: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; padding: 15px; border-radius: 4px;">
                        <label style="color: #f87171; font-weight: 700; display: block; margin-bottom: 8px;"><i class="bi bi-info-circle"></i> Rejection Reason</label>
                        <p style="color: #cbd5e1; margin: 0;">{{ $user->rejection_reason }}</p>
                    </div>
                @endif

                @if ($user->approved_by)
                    <hr style="border-color: rgba(148, 163, 184, 0.2); margin: 30px 0;">
                    <div style="background-color: rgba(99, 102, 241, 0.1); border-left: 4px solid #6366f1; padding: 15px; border-radius: 4px;">
                        <label style="color: #a5b4fc; font-weight: 700; display: block; margin-bottom: 8px;"><i class="bi bi-check-circle"></i> Approval Details</label>
                        <p style="color: #cbd5e1; margin: 0;">
                            <strong>Approved by:</strong> {{ $user->approvedBy->name }} <br>
                            <strong>Date:</strong> {{ $user->approved_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Action Panel -->
    <div class="col-lg-4">
        <div class="glass-card" style="position: sticky; top: 20px;">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-sliders"></i> Actions</h5>

                @if ($user->approval_status === 'pending')
                    <form action="{{ route('admin.users.approve', $user) }}" method="POST" style="margin-bottom: 15px;">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" style="padding: 12px; font-weight: 600;">
                            <i class="bi bi-check-circle"></i> Approve Registration
                        </button>
                    </form>

                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal" style="padding: 12px; font-weight: 600;">
                        <i class="bi bi-x-circle"></i> Reject Registration
                    </button>
                @else
                    <div style="background-color: rgba(99, 102, 241, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <p style="color: #cbd5e1; margin: 0;">This registration has already been {{ $user->approval_status }}.</p>
                    </div>
                @endif

                <!-- Roles -->
                <hr style="border-color: rgba(148, 163, 184, 0.2); margin: 25px 0;">
                <h6 style="color: #cbd5e1; font-weight: 700; margin-bottom: 15px;"><i class="bi bi-shield-lock"></i> Assigned Roles</h6>
                <div>
                    @forelse ($user->roles as $role)
                        <span style="
                            display: inline-block;
                            padding: 5px 10px;
                            border-radius: 4px;
                            background-color: rgba(99, 102, 241, 0.2);
                            color: #a5b4fc;
                            font-size: 0.85rem;
                            margin-bottom: 8px;
                            margin-right: 8px;
                        ">{{ $role->name }}</span>
                    @empty
                        <p style="color: #94a3b8; font-size: 0.9rem;">No roles assigned yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: rgba(15, 15, 26, 0.95); border: 1px solid rgba(99, 102, 241, 0.3);">
            <div class="modal-header" style="border-bottom: 1px solid rgba(99, 102, 241, 0.3);">
                <h5 class="modal-title" style="color: #f1f5f9;">Reject Registration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1);"></button>
            </div>
            <form action="{{ route('admin.users.reject', $user) }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 20px;">
                    <p style="color: #cbd5e1; margin-bottom: 20px;">
                        Please provide a reason for rejecting <strong style="color: #e2e8f0;">{{ $user->name }}'s</strong> registration.
                    </p>
                    <label style="color: #cbd5e1; display: block; margin-bottom: 8px; font-weight: 600;">Rejection Reason</label>
                    <textarea name="reason" class="form-control" rows="5" placeholder="Explain why this registration is being rejected..." style="background-color: rgba(255, 255, 255, 0.06); border: 1px solid rgba(99, 102, 241, 0.3); color: #e2e8f0; resize: vertical;" required></textarea>
                    <small style="color: #94a3b8; display: block; margin-top: 8px;">This reason will be stored in the system.</small>
                </div>
                <div class="modal-footer" style="border-top: 1px solid rgba(99, 102, 241, 0.3);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Registration</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
