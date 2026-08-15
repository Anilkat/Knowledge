@extends('layouts.app')
@section('title', 'User Profile Review - ' . $user->name)

@section('content')
<style>
    .profile-banner {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(6, 214, 160, 0.08));
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(79, 70, 229, 0.15);
        margin-bottom: 24px;
        position: relative;
    }
    .profile-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        border: none;
        padding: 28px;
        height: 100%;
    }
    .avatar-large {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 2.2rem;
        border: 4px solid #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.15);
    }
    .info-label {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 0.98rem;
        color: #1e293b;
        font-weight: 600;
    }
    .btn-approve-glow {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 0.92rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: all 0.2s ease;
        width: 100%;
    }
    .btn-approve-glow:hover {
        background: linear-gradient(135deg, #059669, #047857);
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
        transform: translateY(-2px);
    }
    .btn-reject-glow {
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fee2e2;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 0.92rem;
        transition: all 0.2s ease;
        width: 100%;
    }
    .btn-reject-glow:hover {
        background: #fee2e2;
        color: #991b1b;
        border-color: #fca5a5;
    }
    .status-badge-lg {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-approved { background: #dcfce7; color: #16a34a; }
    .status-rejected { background: #fee2e2; color: #dc2626; }
    
    .timeline-item {
        position: relative;
        padding-left: 28px;
        padding-bottom: 20px;
        border-left: 2px solid #f1f5f9;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
        border-left-color: transparent;
    }
    .timeline-dot {
        position: absolute;
        left: -7px;
        top: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #4f46e5;
    }
</style>

@php
    $photo = null;
    if ($user->student && $user->student->photo) $photo = $user->student->photo;
    elseif ($user->faculty && $user->faculty->photo) $photo = $user->faculty->photo;
    elseif ($user->staff && $user->staff->photo) $photo = $user->staff->photo;

    $initials = collect(explode(' ', $user->name))->map(fn($s) => strtoupper(substr($s, 0, 1)))->take(2)->join('');
    $memberCode = $user->member_id ?: 'MEM' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
@endphp

<!-- Profile Banner -->
<div class="profile-banner d-flex justify-content-between align-items-center flex-wrap gap-4">
    <div class="d-flex align-items-center gap-4 flex-wrap">
        @if($photo)
            <img src="{{ asset('storage/' . $photo) }}" alt="User Photo" class="avatar-large">
        @else
            <div class="avatar-large" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5;">
                {{ $initials }}
            </div>
        @endif
        <div>
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <h3 class="fw-bold m-0" style="color: #1e293b;">{{ $user->name }}</h3>
                <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 0.82rem;">{{ $memberCode }}</span>
                @if ($user->approval_status === 'pending')
                    <span class="status-badge-lg status-pending"><i class="bi bi-hourglass-split"></i> Pending Approval</span>
                @elseif ($user->approval_status === 'approved')
                    <span class="status-badge-lg status-approved"><i class="bi bi-check-circle-fill"></i> Approved</span>
                @else
                    <span class="status-badge-lg status-rejected"><i class="bi bi-x-circle-fill"></i> Rejected</span>
                @endif
            </div>
            <div class="text-secondary small d-flex align-items-center gap-3 flex-wrap">
                <span><i class="bi bi-envelope me-1 text-primary"></i>{{ $user->email }}</span>
                @if($user->phone)
                    <span><i class="bi bi-telephone me-1 text-primary"></i>{{ $user->phone }}</span>
                @endif
                <span><i class="bi bi-calendar3 me-1 text-primary"></i>Registered {{ $user->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.users.pending') }}" class="btn btn-white border shadow-sm rounded-pill px-3 py-2 fw-semibold text-secondary" style="font-size: 0.85rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Queue
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.85rem;">
            <i class="bi bi-people me-1"></i> All Users
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: User Profile Details -->
    <div class="col-lg-8">
        <!-- Card 1: Account Information -->
        <div class="profile-card mb-4">
            <h6 class="fw-bold mb-4" style="color: #1e293b;">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>Account & Contact Details
            </h6>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Member ID</div>
                    <div class="info-value"><span class="badge bg-light text-dark border font-monospace" style="font-size:0.85rem;">{{ $memberCode }}</span></div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Account Status</div>
                    <div class="info-value">
                        @if($user->is_active ?? true)
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="bi bi-check-circle me-1"></i> Active</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1"><i class="bi bi-slash-circle me-1"></i> Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Registered Date</div>
                    <div class="info-value">{{ $user->created_at->format('M d, Y h:i A') }} <span class="text-secondary small font-normal">({{ $user->created_at->diffForHumans() }})</span></div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Assigned Roles</div>
                    <div class="info-value">
                        @forelse($user->roles as $role)
                            <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="background:#e0e7ff; color:#4f46e5;">{{ ucfirst($role->name) }}</span>
                        @empty
                            <span class="text-secondary small">No roles assigned</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Role Profiles (Student / Faculty / Staff) -->
            @if ($user->student)
                <hr class="my-4" style="border-color: #f1f5f9;">
                <h6 class="fw-bold mb-3" style="color: #1e293b;">
                    <i class="bi bi-mortarboard-fill text-warning me-2"></i>Student Academic Profile
                </h6>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-label">Student / Enrollment ID</div>
                        <div class="info-value">{{ $user->student->student_id ?? $user->student->enrollment_id ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Department</div>
                        <div class="info-value">{{ $user->student->department ?? 'General' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Semester</div>
                        <div class="info-value">{{ $user->student->semester ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Faculty</div>
                        <div class="info-value">{{ $user->student->faculty ?? 'N/A' }}</div>
                    </div>
                </div>
            @endif

            @if ($user->faculty)
                <hr class="my-4" style="border-color: #f1f5f9;">
                <h6 class="fw-bold mb-3" style="color: #1e293b;">
                    <i class="bi bi-person-badge-fill text-info me-2"></i>Faculty Academic Profile
                </h6>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-label">Faculty Code / ID</div>
                        <div class="info-value">{{ $user->faculty->faculty_id ?? $user->faculty->faculty_code ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Department</div>
                        <div class="info-value">{{ $user->faculty->department ?? 'General' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Designation</div>
                        <div class="info-value">{{ $user->faculty->designation ?? 'Faculty Member' }}</div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Card 2: Rejection Reason / Approval Info -->
        @if ($user->approval_status === 'rejected' && $user->rejection_reason)
            <div class="p-4 rounded-4 mb-4" style="background: #fff5f5; border: 1px solid #fee2e2;">
                <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Registration Rejection Reason</h6>
                <p class="text-dark mb-0" style="font-size: 0.92rem; line-height: 1.5;">{{ $user->rejection_reason }}</p>
            </div>
        @endif

        @if ($user->approved_by)
            <div class="p-4 rounded-4 mb-4" style="background: #f0fdf4; border: 1px solid #dcfce7;">
                <h6 class="fw-bold text-success mb-2"><i class="bi bi-shield-check me-2"></i>Approval Audit Log</h6>
                <div class="text-dark small">
                    Approved by <strong>{{ $user->approvedBy->name ?? 'Administrator' }}</strong> on 
                    <strong>{{ $user->approved_at ? $user->approved_at->format('M d, Y h:i A') : 'N/A' }}</strong>
                </div>
            </div>
        @endif

        <!-- Card 3: Recent Borrowing History -->
        @if(isset($borrowingHistory) && $borrowingHistory->count() > 0)
            <div class="profile-card">
                <h6 class="fw-bold mb-4" style="color: #1e293b;">
                    <i class="bi bi-clock-history text-indigo me-2"></i>Recent Borrowing Transactions
                </h6>
                <div class="table-responsive">
                    <table class="table align-middle" style="font-size: 0.85rem;">
                        <thead>
                            <tr class="text-secondary uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                <th>Book Title</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowingHistory as $br)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $br->bookCopy->book->title ?? 'Library Book' }}</td>
                                    <td class="text-secondary">{{ \Carbon\Carbon::parse($br->issue_date)->format('M d, Y') }}</td>
                                    <td class="text-secondary">{{ \Carbon\Carbon::parse($br->due_date)->format('M d, Y') }}</td>
                                    <td>
                                        @if($br->status === 'issued')
                                            <span class="badge bg-success-subtle text-success rounded-pill">Issued</span>
                                        @elseif($br->status === 'overdue')
                                            <span class="badge bg-danger-subtle text-danger rounded-pill">Overdue</span>
                                        @else
                                            <span class="badge bg-light text-secondary rounded-pill">Returned</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Administrative Action Sidebar -->
    <div class="col-lg-4">
        <div class="profile-card" style="position: sticky; top: 20px;">
            <h6 class="fw-bold mb-4" style="color: #1e293b;">
                <i class="bi bi-sliders text-primary me-2"></i>Administrative Actions
            </h6>

            @if ($user->approval_status === 'pending')
                <div class="p-3 mb-4 rounded-3" style="background: #fffbeb; border: 1px solid #fef3c7;">
                    <div class="d-flex align-items-center gap-2 text-warning mb-1" style="font-size: 0.85rem;">
                        <i class="bi bi-hourglass-split"></i> <strong>Approval Required</strong>
                    </div>
                    <span class="text-secondary small">This user is waiting for approval to access system features.</span>
                </div>

                <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="btn-approve-glow d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-check-circle-fill"></i> Approve Registration
                    </button>
                </form>

                <button type="button" class="btn-reject-glow d-flex align-items-center justify-content-center gap-2 mb-4" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle-fill"></i> Reject Registration
                </button>
            @else
                <div class="p-3 mb-4 rounded-3 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <span class="text-secondary small d-block mb-1">Current Approval Status</span>
                    <strong class="text-dark d-block" style="font-size: 1rem;">
                        {{ ucfirst($user->approval_status) }}
                    </strong>
                </div>

                <!-- Re-Approve / Action toggles for non-pending -->
                @if($user->approval_status === 'rejected')
                    <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="mb-3">
                        @csrf
                        <button type="submit" class="btn-approve-glow d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-check-circle-fill"></i> Re-Approve User
                        </button>
                    </form>
                @endif
            @endif

            @if($user->approval_status === 'approved')
                <!-- Member Pass & QR Code Card -->
                <div class="p-3 mb-4 rounded-3 text-center" style="background: rgba(99, 102, 241, 0.05); border: 1px dashed rgba(99, 102, 241, 0.3);">
                    <div class="d-flex justify-content-center mb-2">
                        <img src="{{ $user->qr_code_url }}" alt="Member QR Code" style="width: 100px; height: 100px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; padding: 4px;">
                    </div>
                    <div class="font-monospace fw-bold text-dark mb-1" style="font-size: 0.85rem;">{{ $memberCode }}</div>
                    <small class="text-muted d-block mb-3" style="font-size: 0.72rem;">Encodes Full Patron Profile &amp; Verification</small>
                    <button type="button" class="btn btn-sm btn-primary-glow w-100 rounded-pill d-inline-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#libraryCardModal">
                        <i class="bi bi-qr-code"></i> Print Digital Library Pass
                    </button>
                </div>
            @endif

            <!-- Account Activation Toggles -->
            <hr class="my-4" style="border-color: #f1f5f9;">
            
            <h6 class="fw-bold mb-3" style="color: #1e293b; font-size: 0.88rem;">
                <i class="bi bi-shield-lock me-2 text-indigo"></i>Account Settings
            </h6>

            @if($user->is_active ?? true)
                <form action="{{ route('admin.users.deactivate', $user) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning text-dark w-100 rounded-3 fw-bold btn-sm py-2">
                        <i class="bi bi-slash-circle me-1"></i> Deactivate Account
                    </button>
                </form>
            @else
                <form action="{{ route('admin.users.activate', $user) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-success w-100 rounded-3 fw-bold btn-sm py-2">
                        <i class="bi bi-check-circle me-1"></i> Activate Account
                    </button>
                </form>
            @endif

            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" class="mt-2" onsubmit="return confirm('Send password reset email to {{ $user->email }}?');">
                @csrf
                <button type="submit" class="btn btn-light border text-secondary w-100 rounded-3 fw-semibold btn-sm py-2">
                    <i class="bi bi-key me-1"></i> Reset Password
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true" style="backdrop-filter: blur(6px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; background: #ffffff;">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title fw-bold text-dark" id="rejectModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Reject User Registration
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.reject', $user) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-3">Please state the reason for rejecting <strong>{{ $user->name }}</strong>'s registration application.</p>
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label small fw-bold text-dark mb-1">Rejection Reason</label>
                        <textarea name="reason" id="reject_reason" class="form-control" rows="4" placeholder="Explain why this registration is being rejected..." required style="border-radius: 10px; background: #f8fafc; border: 1px solid #cbd5e1; font-size: 0.88rem;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger fw-bold px-4" style="border-radius: 8px;">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Digital Library ID Card Modal -->
<x-digital-library-card :user="$user" />

@endsection
