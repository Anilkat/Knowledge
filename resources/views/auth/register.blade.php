<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Knowledge AI Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 30% 40%, rgba(99,102,241,0.12) 0%, transparent 50%),
                        radial-gradient(ellipse at 70% 60%, rgba(6,214,160,0.08) 0%, transparent 50%);
            z-index: -1;
        }
        .register-container { width: 100%; max-width: 480px; }
        .register-card {
            background: rgba(25,25,40,0.75);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.5);
            padding: 36px 32px;
        }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand h1 {
            font-size: 1.4rem; font-weight: 800;
            background: linear-gradient(135deg, #818cf8, #06d6a0);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .brand p { font-size: 0.82rem; color: #94a3b8; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
        .form-group input, .form-group select {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 11px 14px;
            color: #f1f5f9;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none; border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }
        .form-group select option { background: #1a1a2e; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .btn-register {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none; border-radius: 10px;
            color: white; font-size: 0.95rem;
            font-weight: 700; font-family: 'Inter', sans-serif;
            cursor: pointer; transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
            margin-top: 8px;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,102,241,0.45); }
        .footer-link { text-align: center; margin-top: 16px; font-size: 0.82rem; color: #94a3b8; }
        .footer-link a { color: #818cf8; text-decoration: none; font-weight: 600; }
        .error-msg {
            background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2);
            border-radius: 8px; padding: 10px 14px; font-size: 0.82rem; color: #f87171; margin-bottom: 16px;
        }
        .conditional-field { display: none; }
        .conditional-field.show { display: block; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="brand">
                <h1><i class="bi bi-book-half"></i> Gyankosh Smart Knowledge Management System</h1>
                <p>Create your Account</p>
            </div>

            @if($errors->any())
                <div class="error-msg">
                    <i class="bi bi-exclamation-circle"></i>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@university.edu" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Repeat password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Register As</label>
                    <select name="role" id="roleSelect" required onchange="toggleRoleFields()">
                        <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>
                
                <div class="form-group" id="departmentField">
                    <label>Department</label>
                    <input type="text" name="department" id="departmentInput" value="{{ old('department') }}" placeholder="e.g. Computer Science & Engineering">
                </div>

                <!-- Student fields -->
                <div id="studentFields" class="conditional-field show">
                    <div class="form-group">
                        <label>Semester</label>
                        <input type="text" name="semester" value="{{ old('semester') }}" placeholder="e.g. 6th">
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
