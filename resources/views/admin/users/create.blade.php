@extends('layouts.app')

@section('page-title', 'Add New User')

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

    .glass-input option {
        background: #ffffff;
        color: #0f172a;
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

    .role-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #f8fafc;
    }

    .role-card:hover {
        border-color: #6366f1;
        background: #f5f7ff;
    }
    .role-card.selected {
        border-color: #4f46e5;
        background: #eef2ff;
        box-shadow: 0 0 0 1px #4f46e5;
    }

    .role-card input[type=radio] { display: none; }

    .role-card-title {
        font-weight: 600;
        color: #0f172a;
        font-size: 14px;
    }

    .role-card-desc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    .role-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .role-icon.student  { background: rgba(59,130,246,0.15); color: #2563eb; }
    .role-icon.faculty  { background: rgba(168,85,247,0.15); color: #9333ea; }
    .role-icon.staff    { background: rgba(34,197,94,0.15);  color: #16a34a; }
    .role-icon.admin    { background: rgba(239,68,68,0.15);  color: #dc2626; }

    .conditional-section { display: none; animation: fadeIn 0.3s ease; }
    .conditional-section.show { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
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
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35); }

    .password-strength {
        height: 5px; border-radius: 3px;
        background: #e2e8f0;
        margin-top: 8px; overflow: hidden;
    }
    .password-strength-bar { height: 100%; border-radius: 3px; transition: all 0.4s ease; width: 0; }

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
                <div class="d-flex align-items-center gap-4 mb-4 p-3 rounded-3" style="background: #f8fafc; border: 1.5px dashed #cbd5e1;">
                    <div style="position: relative;">
                        <div id="photoPreviewContainer" style="width: 80px; height: 80px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px solid var(--primary, #4f46e5);">
                            <i class="bi bi-person-fill" id="photoDefaultIcon" style="font-size: 2.2rem; color: #64748b;"></i>
                            <img id="photoPreviewImg" src="#" alt="Photo Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <label class="form-label mb-1 fw-bold">User Profile Photo</label>
                        <input type="file" name="photo" id="photoInput" class="glass-input @error('photo') border-danger @enderror" accept="image/*" style="font-size: 0.85rem; padding: 8px 12px; background: #ffffff;">
                        <div class="text-secondary small mt-1" style="font-size: 0.78rem; color: #64748b;">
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
                               placeholder="(980) 000-0000" value="{{ old('phone') }}">
                        @error('phone') <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department / Academic Program</label>
                        <input type="text" name="department" list="adminProgramsList" class="glass-input"
                               placeholder="Select or enter program / department" value="{{ old('department') }}">
                        <datalist id="adminProgramsList">
                            @foreach(\App\Models\Student::PROGRAMS as $prog)
                                <option value="{{ $prog }}">
                            @endforeach
                        </datalist>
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
                                <div class="role-card-title">{{ $labels[$r] }}</div>
                                <div class="role-card-desc">{{ $descs[$r] }}</div>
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
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;">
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
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;">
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
                <div style="color:#475569; font-size:13px; line-height:1.7;">
                    <p class="mb-2">Creating a new user will:</p>
                    <ul style="padding-left:18px; margin-bottom: 0;">
                        <li>Generate a unique Member ID</li>
                        <li>Set account as <strong style="color:#16a34a;">Approved</strong></li>
                        <li>Grant role-based permissions</li>
                    </ul>
                </div>

                <hr style="border-color: #e2e8f0; margin: 20px 0;">

                <div class="d-grid gap-2">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-person-plus me-2"></i>Create User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary text-center" style="padding: 12px; border-radius: 10px; font-weight: 500;">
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
