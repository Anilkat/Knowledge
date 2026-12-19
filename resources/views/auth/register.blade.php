<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — GyanKosh Smart Knowledge Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #f0f2f5;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 20% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(6, 214, 160, 0.06) 0%, transparent 50%),
                        radial-gradient(ellipse at 50% 80%, rgba(239, 68, 68, 0.04) 0%, transparent 50%);
            z-index: -1;
        }
        .register-container { width: 100%; max-width: 520px; }
        .register-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 10px 35px -10px rgba(0,0,0,0.06);
            padding: 38px 34px;
        }
        .brand { text-align: center; margin-bottom: 26px; }
        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 12px;
        }
        .brand h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .brand h1 .highlight {
            background: linear-gradient(135deg, #4f46e5, #06d6a0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand p { font-size: 0.86rem; color: #64748b; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-group input, .form-group select {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 11px 14px;
            color: #0f172a;
            font-size: 0.9rem;
            font-family: inherit;
            font-weight: 500;
            transition: all 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(79,70,229,0.12);
        }
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            padding-right: 44px;
        }
        .password-toggle-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #64748b;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border-radius: 8px;
            line-height: 1;
            transition: color 0.2s ease, background-color 0.2s ease;
        }
        .password-toggle-btn:hover {
            color: #4f46e5;
            background-color: rgba(79, 70, 229, 0.08);
        }
        .password-toggle-btn:focus-visible {
            outline: 2px solid #4f46e5;
            outline-offset: 2px;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .btn-register {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.96rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
            margin-top: 8px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79,70,229,0.4);
            background: linear-gradient(135deg, #4338ca, #4f46e5);
        }
        .footer-link { text-align: center; margin-top: 20px; font-size: 0.85rem; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 16px; }
        .footer-link a { color: #4f46e5; text-decoration: none; font-weight: 600; }
        .footer-link a:hover { text-decoration: underline; }
        .error-msg {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            color: #dc2626;
            margin-bottom: 18px;
        }
        .conditional-field { display: none; }
        .conditional-field.show { display: block; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="brand">
                <div class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <h1>Join <span class="highlight">GyanKosh</span></h1>
                <p>Create your smart academic library account</p>
            </div>

            @if($errors->any())
                <div class="error-msg">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" required autofocus>
                </div>
                <div class="form-group">
                    <label>Institutional Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@university.edu" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="registerPassword" name="password" placeholder="Min 6 characters" required autocomplete="new-password">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('registerPassword', this)" aria-label="Show password" title="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="registerPasswordConfirm">Confirm Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="registerPasswordConfirm" name="password_confirmation" placeholder="Repeat password" required autocomplete="new-password">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('registerPasswordConfirm', this)" aria-label="Show password" title="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Register As</label>
                    <select name="role" id="roleSelect" required onchange="toggleRoleFields()">
                        <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="faculty/staff" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                        <!-- <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option> -->
                    </select>
                </div>
                
                <div class="form-group" id="departmentField">
                    <label id="deptLabel">Department / Academic Program</label>
                    <input type="text" name="department" id="departmentInput" list="programsList" value="{{ old('department') }}" placeholder="Select or enter your academic program">
                    <datalist id="programsList">
                        @foreach(\App\Models\Student::getPrograms() as $prog)
                            <option value="{{ $prog }}">
                        @endforeach
                    </datalist>
                </div>

                <!-- Student fields -->
                <div id="studentFields" class="conditional-field show">
                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" id="semesterSelect">
                            <option value="">-- Select Semester --</option>
                            @foreach(\App\Models\Student::SEMESTERS as $sem)
                                <option value="{{ $sem }}" {{ old('semester') == $sem ? 'selected' : '' }}>{{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Faculty fields -->
                <div id="facultyFields" class="conditional-field">
                    <div class="form-group">
                        <label>Designation</label>
                        <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Professor">
                    </div>
                </div>

                <!-- Staff fields -->
                <div id="staffFields" class="conditional-field">
                    <div class="form-group">
                        <label>Job Role</label>
                        <input type="text" name="job_role" value="{{ old('job_role') }}" placeholder="e.g. Librarian">
                    </div>
                </div>

                <button type="submit" class="btn-register">Create Account</button>
            </form>

            <div class="footer-link">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
            btn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        }

        function toggleRoleFields() {
            const role = document.getElementById('roleSelect').value;
            document.getElementById('studentFields').classList.toggle('show', role === 'student');
            document.getElementById('facultyFields').classList.toggle('show', role === 'faculty');
            document.getElementById('staffFields').classList.toggle('show', role === 'staff');
            
            const deptField = document.getElementById('departmentField');
            if(role === 'staff') {
                deptField.style.display = 'none';
            } else {
                deptField.style.display = 'block';
            }
        }
        toggleRoleFields();
    </script>
</body>
</html>
