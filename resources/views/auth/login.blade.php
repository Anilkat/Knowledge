<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — GyanKosh Smart Knowledge Management</title>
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
        .page-shell {
            width: min(100%, 1120px);
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 40px;
            align-items: center;
        }
        .hero-panel {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: rgba(79, 70, 229, 0.08);
            border: 1px solid rgba(79, 70, 229, 0.2);
            border-radius: 30px;
            color: #4f46e5;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            width: fit-content;
        }
        .hero-panel h1 {
            font-size: clamp(2.4rem, 4.5vw, 3.4rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: #0f172a;
        }
        .hero-panel h1 .brand-text {
            background: linear-gradient(135deg, #4f46e5, #06d6a0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-panel p {
            max-width: 520px;
            font-size: 1rem;
            line-height: 1.7;
            color: #475569;
        }
        .feature-list {
            display: grid;
            gap: 16px;
            margin-top: 8px;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .feature-item span {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .feature-item strong {
            display: block;
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
        }
        .feature-item small {
            color: #64748b;
            font-size: 0.84rem;
        }
        .login-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 35px -10px rgba(0, 0, 0, 0.05);
        }
        .login-panel h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .login-panel p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 26px;
        }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 0.84rem;
            font-weight: 600;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            padding: 12px 16px;
            font-size: 0.92rem;
            font-family: inherit;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
            outline: none;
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
            right: 10px;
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
            font-size: 1.15rem;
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
        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }
        .login-actions .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 0;
        }
        .form-check input[type="checkbox"] {
            accent-color: #4f46e5;
            width: 17px;
            height: 17px;
        }
        .form-check label {
            color: #475569;
            font-size: 0.86rem;
            cursor: pointer;
            font-weight: 500;
        }
        .forgot-link {
            color: #4f46e5;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-login {
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 12px;
            font-size: 0.96rem;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            font-family: inherit;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
            background: linear-gradient(135deg, #4338ca, #4f46e5);
        }
        .helper-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
            color: #64748b;
            font-size: 0.85rem;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }
        .helper-links a { color: #4f46e5; text-decoration: none; font-weight: 600; }
        .helper-links a:hover { text-decoration: underline; }
        .error-msg {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #dc2626;
            font-size: 0.86rem;
            font-weight: 500;
        }
        @media (max-width: 900px) {
            .page-shell { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .login-panel { padding: 28px 20px; }
            .hero-panel h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <section class="hero-panel">
            <div class="brand-badge">
                <i class="bi bi-book-half"></i> GyanKosh Platform
            </div>
            <h1>Smart Knowledge <br><span class="brand-text">Management System</span></h1>
            <p>Sign in to access your personalized research recommendations, smart circulation console, and real-time library analytics.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <span><i class="bi bi-lightning-charge-fill"></i></span>
                    <div>
                        <strong>Fast & Secure Access</strong>
                        <small>Role-aware authentication for Admins, Librarians, Faculty & Students.</small>
                    </div>
                </div>
                <div class="feature-item">
                    <span><i class="bi bi-robot"></i></span>
                    <div>
                        <strong>AI NLP Chatbot</strong>
                        <small>Ask catalog queries, due dates, fines, and receive smart recommendations.</small>
                    </div>
                </div>
                <div class="feature-item">
                    <span><i class="bi bi-shield-check"></i></span>
                    <div>
                        <strong>Smart Circulation</strong>
                        <small>QR barcode scanning, real-time inventory tracking, and due date alerts.</small>
                    </div>
                </div>
            </div>
        </section>

        <section class="login-panel">
            <h2>Sign in to your account</h2>
            <!-- <p>Enter your institutional credentials and select your role.</p> -->

            @if($errors->any())
                <div class="error-msg">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email"> Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@university.edu" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                        <button type="button" class="password-toggle-btn" id="togglePasswordBtn" aria-label="Show password" title="Show password">
                            <i class="bi bi-eye" id="passwordToggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="role">Login Role</label>
                    <select id="role" name="role" required>
                        <option value="">-- Select Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}> Admin</option>
                        <option value="librarian" {{ old('role') == 'librarian' ? 'selected' : '' }}>Librarian</option>
                        <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty / Staff</option>
                        <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                </div>
                <div class="login-actions">
                    <label class="form-check">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </label>
                    <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div class="helper-links">
                <span>New here? <a href="{{ route('register') }}">Create an account</a></span>
                <span>Need help? <a href="mailto:support@library.local">Contact support</a></span>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('passwordToggleIcon');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    if (isPassword) {
                        toggleIcon.className = 'bi bi-eye-slash';
                        toggleBtn.setAttribute('title', 'Hide password');
                        toggleBtn.setAttribute('aria-label', 'Hide password');
                    } else {
                        toggleIcon.className = 'bi bi-eye';
                        toggleBtn.setAttribute('title', 'Show password');
                        toggleBtn.setAttribute('aria-label', 'Show password');
                    }
                });
            }
        });
    </script>
</body>
</html>