@extends('layouts.app')

@section('page-title', 'Add New User')

@section('extra-css')
<style>
    .form-card {
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(102, 126, 234, 0.3);
    }

    .glass-input {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.12);
        color: #e0e0e0;
        border-radius: 10px;
        padding: 12px 16px;
        transition: all 0.3s ease;
        width: 100%;
    }

    .glass-input:focus {
        background: rgba(255,255,255,0.08);
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        color: #e0e0e0;
    }

    .glass-input::placeholder { color: #5a5a7a; }

    .glass-input option { background: #1a1f2e; color: #e0e0e0; }

    .form-label {
        color: #a0a0c0;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }

    .form-label .required { color: #ef4444; margin-left: 3px; }

    .role-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.02);
    }

    .role-card:hover { border-color: var(--primary); background: rgba(102, 126, 234, 0.08); }
    .role-card.selected { border-color: var(--primary); background: rgba(102, 126, 234, 0.15); }

    .role-card input[type=radio] { display: none; }

    .role-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
    }

    .role-icon.student  { background: rgba(59,130,246,0.2); color: #3b82f6; }
    .role-icon.faculty  { background: rgba(168,85,247,0.2); color: #a855f7; }
    .role-icon.staff    { background: rgba(34,197,94,0.2);  color: #22c55e; }
    .role-icon.admin    { background: rgba(239,68,68,0.2);  color: #ef4444; }

    .conditional-section { display: none; animation: fadeIn 0.3s ease; }
    .conditional-section.show { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .page-breadcrumb {
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 24px; color: #6a6a8a; font-size: 14px;
    }
    .page-breadcrumb a { color: var(--primary); text-decoration: none; }
    .page-breadcrumb a:hover { text-decoration: underline; }

    .btn-submit {
        background: linear-gradient(135deg, var(--primary), #a78bfa);
        border: none; color: white;
        padding: 14px 32px; border-radius: 10px;
        font-size: 15px; font-weight: 600;
        cursor: pointer; transition: all 0.3s ease;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(102,126,234,0.4); }

    .password-strength {
        height: 4px; border-radius: 2px;
        background: rgba(255,255,255,0.1);
        margin-top: 8px; overflow: hidden;
    }
    .password-strength-bar { height: 100%; border-radius: 2px; transition: all 0.4s ease; width: 0; }

    .strength-weak   { background: #ef4444; width: 33%; }
    .strength-medium { background: #eab308; width: 66%; }
    .strength-strong { background: #22c55e; width: 100%; }
</style>
@endsection

@section('content')
{{-- Breadcrumb --}}
<div class="page-breadcrumb">
    <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
    <span>Add New User</span>
</div>

<form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" id="createUserForm">
    @csrf

    <div class="row g-4">
        {{-- Left Column --}}
        <div class="col-lg-8">

            {{-- Personal Information --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-person me-2"></i>Personal Information</div>
                
                {{-- Profile Photo Upload Section --}}
                <div class="d-flex align-items-center gap-4 mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px dashed rgba(255,255,255,0.15);">
                    <div style="position: relative;">
                        <div id="photoPreviewContainer" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px solid var(--primary);">
                            <i class="bi bi-person-fill" id="photoDefaultIcon" style="font-size: 2.2rem; color: #6a6a8a;"></i>
                            <img id="photoPreviewImg" src="#" alt="Photo Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <label class="form-label mb-1 fw-bold">User Profile Photo</label>
                        <input type="file" name="photo" id="photoInput" class="glass-input @error('photo') border-danger @enderror" accept="image/*" style="font-size: 0.85rem; padding: 8px 12px;">
                        <div class="text-secondary small mt-1" style="font-size: 0.78rem; color: #6a6a8a;">
                            Upload profile picture (JPG, PNG, WEBP, max 2MB).
                        </div>
                        @error('photo') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" name="name" class="glass-input @error('name') border-danger @enderror"
                               placeholder="Enter full name" value="{{ old('name') }}" required>
                        @error('name') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" class="glass-input @error('email') border-danger @enderror"
                               placeholder="user@example.com" value="{{ old('email') }}" required>
                        @error('email') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="glass-input @error('phone') border-danger @enderror"
                               placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
                        @error('phone') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="glass-input"
                               placeholder="e.g. Computer Science" value="{{ old('department') }}">
                    </div>
                </div>
            </div>

            {{-- Role Selection --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-shield me-2"></i>Role & Access</div>
                <div class="row g-3">
                    @foreach(['student','faculty','staff','admin'] as $r)
                    @php
                        $icons = ['student'=>'bi-mortarboard','faculty'=>'bi-briefcase','staff'=>'bi-building','admin'=>'bi-shield-check'];
                        $labels = ['student'=>'Student','faculty'=>'Faculty','staff'=>'Staff','admin'=>'Administrator'];
                        $descs  = ['student'=>'Library member with borrowing privileges','faculty'=>'Academic staff with extended access','staff'=>'Administrative & support staff','admin'=>'Full system administration access'];
                    @endphp
                    <div class="col-md-6">
                        <label class="role-card {{ old('role') === $r ? 'selected' : '' }}" id="role-card-{{ $r }}">
                            <input type="radio" name="role" value="{{ $r }}" {{ old('role') === $r ? 'checked' : '' }}>
                            <div class="role-icon {{ $r }}"><i class="bi {{ $icons[$r] }}"></i></div>
                            <div>
                                <div style="font-weight:600;color:#e0e0e0;">{{ $labels[$r] }}</div>
                                <div style="font-size:12px;color:#6a6a8a;">{{ $descs[$r] }}</div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
                @error('role') <div class="text-danger mt-2" style="font-size:12px;">{{ $message }}</div> @enderror

                {{-- Student-specific fields --}}
                <div class="conditional-section mt-3 {{ old('role') === 'student' ? 'show' : '' }}" id="student-fields">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Enrollment ID</label>
                            <input type="text" name="enrollment_id" class="glass-input" placeholder="e.g. STU-2024-001" value="{{ old('enrollment_id') }}">
                        </div>
                    </div>
                </div>

                {{-- Faculty-specific fields --}}
                <div class="conditional-section mt-3 {{ old('role') === 'faculty' ? 'show' : '' }}" id="faculty-fields">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Faculty Code</label>
                            <input type="text" name="faculty_code" class="glass-input" placeholder="e.g. FAC-001" value="{{ old('faculty_code') }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Password --}}
            <div class="form-card">
                <div class="form-section-title"><i class="bi bi-lock me-2"></i>Set Password</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="passwordInput"
                                   class="glass-input @error('password') border-danger @enderror"
                                   placeholder="Min. 8 characters" required>
                            <button type="button" onclick="togglePwd('passwordInput', this)"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#6a6a8a;cursor:pointer;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength mt-1"><div class="password-strength-bar" id="strengthBar"></div></div>
                        @error('password') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password_confirmation" id="passwordConfirm"
                                   class="glass-input" placeholder="Repeat password" required>
                            <button type="button" onclick="togglePwd('passwordConfirm', this)"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#6a6a8a;cursor:pointer;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">
            <div class="form-card" style="position:sticky;top:20px;">
                <div class="form-section-title"><i class="bi bi-info-circle me-2"></i>Summary</div>
                <div style="color:#8a8a9a; font-size:13px; line-height:1.7;">
                    <p>Creating a new user will:</p>
                    <ul style="padding-left:16px;">
                        <li>Generate a unique Member ID</li>
                        <li>Set account as <strong style="color:#22c55e;">Approved</strong></li>
                        <li>Grant role-based permissions</li>
                    </ul>
                </div>

                <hr style="border-color: rgba(255,255,255,0.08); margin: 20px 0;">

                <div class="d-grid gap-2">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-person-plus me-2"></i>Create User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary text-center" style="padding: 12px; border-radius: 10px;">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('extra-js')
<script>
    // Role card selection
    document.querySelectorAll('.role-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            const radio = this.querySelector('input[type=radio]');
            radio.checked = true;

            // Hide all conditional sections
            document.querySelectorAll('.conditional-section').forEach(s => s.classList.remove('show'));
            // Show relevant section
            const sectionMap = { student: 'student-fields', faculty: 'faculty-fields' };
            if (sectionMap[radio.value]) {
                document.getElementById(sectionMap[radio.value]).classList.add('show');
            }
        });
    });

    // Password strength
    document.getElementById('passwordInput').addEventListener('input', function () {
        const bar = document.getElementById('strengthBar');
        const val = this.value;
        bar.className = 'password-strength-bar';
        if (val.length === 0) { bar.style.width = '0'; return; }
        if (val.length < 8) { bar.classList.add('strength-weak'); }
        else if (val.length < 12 || !/[A-Z]/.test(val) || !/[0-9]/.test(val)) { bar.classList.add('strength-medium'); }
        else { bar.classList.add('strength-strong'); }
    });

    // Toggle password visibility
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
    // Live Profile Photo Preview
    const photoInput = document.getElementById('photoInput');
    const photoPreviewImg = document.getElementById('photoPreviewImg');
    const photoDefaultIcon = document.getElementById('photoDefaultIcon');

    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    photoPreviewImg.src = e.target.result;
                    photoPreviewImg.style.display = 'block';
                    photoDefaultIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else {
                photoPreviewImg.src = '#';
                photoPreviewImg.style.display = 'none';
                photoDefaultIcon.style.display = 'block';
            }
        });
    }
</script>
@endsection
