@extends('layouts.app')

@section('page-title', 'Edit User')

@section('extra-css')
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: var(--primary, #4f46e5);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .glass-input {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #0f172a;
        font-size: 0.95rem;
        font-weight: 500;
        border-radius: 10px;
        padding: 11px 16px;
        transition: all 0.2s ease;
        width: 100%;
    }

    .glass-input:focus {
        background: #ffffff;
        border-color: var(--primary, #4f46e5);
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        color: #0f172a;
    }

    .glass-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }
    .glass-input:disabled {
        background: #f1f5f9;
        color: #475569;
        border-color: #e2e8f0;
        opacity: 1;
        cursor: not-allowed;
    }

    .form-label {
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 3px;
    }

    .user-avatar-lg {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary, #4f46e5), #6366f1);
        display: flex; align-items: center; justify-content: center;
        font-size: 32px; font-weight: 700; color: white;
        margin: 0 auto 16px;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
    }

    .page-breadcrumb {
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 24px; color: #64748b; font-size: 14px;
    }
    .page-breadcrumb a { color: var(--primary, #4f46e5); text-decoration: none; font-weight: 500; }
    .page-breadcrumb a:hover { text-decoration: underline; }

    .btn-submit {
        background: linear-gradient(135deg, var(--primary, #4f46e5), #6366f1);
        border: none; color: white;
        padding: 14px 32px; border-radius: 10px;
        font-size: 15px; font-weight: 600;
        cursor: pointer; transition: all 0.3s ease;
        width: 100%;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35); }

    .info-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }

    .danger-zone {
        border: 1px solid rgba(239,68,68,0.3);
        border-radius: 12px;
        padding: 20px;
        background: rgba(239,68,68,0.04);
        margin-top: 12px;
    }

    .danger-zone-title {
        color: #dc2626; font-size: 13px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;
    }

    .meta-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; border-bottom: 1px solid #f1f5f9;
    }
    .meta-row:last-child { border-bottom: none; }
    .meta-label { color: #64748b; font-size: 13px; }
    .meta-value { color: #0f172a; font-size: 13px; font-weight: 600; }

    /* Reset Password Modal */
    .pwd-modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999;
        align-items: center; justify-content: center;
    }
    .pwd-modal-overlay.show { display: flex; }
    .pwd-modal {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px; padding: 32px; width: 460px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')
{{-- Breadcrumb --}}
<div class="page-breadcrumb">
    <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
    <a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a>
    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
    <span>Edit</span>
</div>

<form action="{{ route('admin.users.update', $user) }}" method="POST" id="editUserForm">
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- Left Column --}}
        <div class="col-lg-8">

            {{-- Personal Info --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-person me-2"></i>Personal Information</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" name="name" class="glass-input @error('name') border-danger @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" class="glass-input @error('email') border-danger @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="glass-input @error('phone') border-danger @enderror"
                               value="{{ old('phone', $user->phone) }}">
                        @error('phone') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department / Academic Program</label>
                        <input type="text" name="department" list="adminProgramsList" class="glass-input"
                               value="{{ old('department', $user->student->department ?? $user->faculty->department ?? '') }}"
                               placeholder="Select or enter program / department">
                        <datalist id="adminProgramsList">
                            @foreach(\App\Models\Student::PROGRAMS as $prog)
                                <option value="{{ $prog }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Member ID</label>
                        <input type="text" class="glass-input" value="{{ $user->formatted_member_id }}" disabled>
                        <small style="color:#5a5a7a;font-size:11px;">Member ID is auto-generated and cannot be changed</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <input type="text" class="glass-input" value="{{ $user->roles->pluck('name')->map('ucfirst')->join(', ') ?: 'No Role' }}" disabled>
                        <small style="color:#5a5a7a;font-size:11px;">Roles are managed separately</small>
                    </div>
                </div>
            </div>

            {{-- Approval Status --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-patch-check me-2"></i>Account Status</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Approval Status</label>
                        <div class="mt-2">
                            @if($user->approval_status === 'approved')
                                <span class="info-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;"><i class="bi bi-check-circle-fill"></i> Approved</span>
                            @elseif($user->approval_status === 'pending')
                                <span class="info-badge" style="background:rgba(234,179,8,0.15);color:#eab308;"><i class="bi bi-hourglass-split"></i> Pending</span>
                            @else
                                <span class="info-badge" style="background:rgba(239,68,68,0.15);color:#ef4444;"><i class="bi bi-x-circle-fill"></i> Rejected</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Active Status</label>
                        <div class="mt-2">
                            @if($user->is_active ?? true)
                                <span class="info-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Active</span>
                            @else
                                <span class="info-badge" style="background:rgba(239,68,68,0.15);color:#ef4444;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Inactive</span>
                            @endif
                            <div class="mt-2" style="font-size:12px;color:#6a6a8a;">
                                Use the <a href="{{ route('admin.users.show', $user) }}" style="color:var(--primary);">user profile page</a> to change active status.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            {{-- Avatar + Quick Info --}}
            <div class="form-card text-center">
                <div class="user-avatar-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <h5 style="color:#0f172a; font-weight:700; margin-bottom:4px;">{{ $user->name }}</h5>
                <div style="color:#64748b; font-size:13px; margin-bottom:16px;">{{ $user->email }}</div>

                <div class="meta-row">
                    <span class="meta-label"><i class="bi bi-calendar3 me-1"></i>Joined</span>
                    <span class="meta-value">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                @if($user->approved_at)
                <div class="meta-row">
                    <span class="meta-label"><i class="bi bi-check2 me-1"></i>Approved</span>
                    <span class="meta-value">{{ $user->approved_at->format('M d, Y') }}</span>
                </div>
                @endif
                <div class="meta-row">
                    <span class="meta-label"><i class="bi bi-hash me-1"></i>Member ID</span>
                    <span class="meta-value">{{ $user->formatted_member_id }}</span>
                </div>
            </div>

            {{-- Save Actions --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-floppy me-2"></i>Actions</div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-floppy me-2"></i>Save Changes
                    </button>
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary text-center" style="padding:12px;border-radius:10px;font-weight:500;">
                        <i class="bi bi-arrow-left me-2"></i>Back to Profile
                    </a>
                    <button type="button" onclick="document.getElementById('resetPwdModal').classList.add('show')"
                            class="btn btn-outline-warning text-center" style="padding:12px;border-radius:10px;font-weight:500;">
                        <i class="bi bi-key me-2"></i>Reset Password
                    </button>
                </div>

                {{-- Danger Zone --}}
                <div class="danger-zone">
                    <div class="danger-zone-title"><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</div>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                          onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn w-100" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:10px;font-weight:500;">
                            <i class="bi bi-trash me-2"></i>Delete This User
                        </button>
                    </form>
                    @else
                    <p style="color:#64748b;font-size:12px;margin:0;">You cannot delete your own account.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</form>

{{-- Reset Password Modal --}}
<div class="pwd-modal-overlay" id="resetPwdModal">
    <div class="pwd-modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <h5 style="color:var(--primary, #4f46e5);margin:0;font-weight:700;"><i class="bi bi-key me-2"></i>Reset Password</h5>
            <button onclick="document.getElementById('resetPwdModal').classList.remove('show')"
                    style="background:none;border:none;color:#64748b;font-size:22px;cursor:pointer;line-height:1;">×</button>
        </div>
        <p style="color:#64748b;font-size:13px;margin-bottom:20px;">
            Set a new password for <strong style="color:#0f172a;">{{ $user->name }}</strong>.
            The user will need to use this password on their next login.
        </p>
        <form action="{{ route('admin.users.reset-password', $user) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">New Password <span class="required">*</span></label>
                <div style="position:relative;">
                    <input type="password" name="new_password" id="newPwdInput" class="glass-input"
                           placeholder="Min. 8 characters" required minlength="8">
                    <button type="button" onclick="togglePwd('newPwdInput', this)"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Confirm New Password <span class="required">*</span></label>
                <div style="position:relative;">
                    <input type="password" name="new_password_confirmation" id="newPwdConfirm" class="glass-input"
                           placeholder="Repeat new password" required>
                    <button type="button" onclick="togglePwd('newPwdConfirm', this)"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-submit" style="width:auto;padding:12px 24px;">
                    <i class="bi bi-check-lg me-2"></i>Reset Password
                </button>
                <button type="button" onclick="document.getElementById('resetPwdModal').classList.remove('show')"
                        class="btn btn-outline-secondary" style="padding:12px 20px;border-radius:10px;flex:1;font-weight:500;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    function togglePwd(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Close modal on overlay click
    document.getElementById('resetPwdModal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('show');
    });
</script>
@endsection
