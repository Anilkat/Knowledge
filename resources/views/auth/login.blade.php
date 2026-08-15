<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Knowledge AI Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, rgba(99,102,241,0.16), transparent 30%),
                        linear-gradient(180deg, #050816 0%, #0d1121 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .page-shell {
            width: min(100%, 1120px);
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 32px;
            align-items: center;
        }
        .hero-panel {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .hero-panel h1 {
            font-size: clamp(2.6rem, 5vw, 4rem);
            line-height: 1.02;
            letter-spacing: -0.04em;
            max-width: 560px;
        }
        .hero-panel p {
            max-width: 520px;
            font-size: 1rem;
            line-height: 1.8;
            color: #cbd5e1;
        }
        .feature-list {
            display: grid;
            gap: 16px;
            margin-top: 16px;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .feature-item span {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: rgba(99,102,241,0.18);
            color: #c7d2fe;
            font-size: 1.1rem;
        }
        .feature-item strong {
            display: block;
            font-size: 0.96rem;
            color: #e2e8f0;
        }
        .feature-item small {
            color: #94a3b8;
        }
        .login-panel {
            background: rgba(15,23,42,0.92);
            border: 1px solid rgba(148,163,184,0.12);
            border-radius: 30px;
            padding: 36px;
            box-shadow: 0 28px 80px rgba(15,23,42,0.35);
        }
        .login-panel h2 {
            font-size: 1.5rem;
            margin-bottom: 6px;
        }
        .login-panel p {
            color: #94a3b8;
            margin-bottom: 28px;
        }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 0.88rem;
            font-weight: 600;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(148,163,184,0.16);
            background: rgba(15,23,42,0.9);
            color: #f8fafc;
            padding: 14px 18px;
            font-size: 0.96rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 6px rgba(99,102,241,0.12);
            outline: none;
        }
        .form-group select {
            appearance: none;
            padding-right: 46px;
            background-image: radial-gradient(circle at calc(100% - 18px) 50%, #818cf8 38%, transparent 0%);
            background-size: 10px 10px;
            background-repeat: no-repeat;
        }
        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 26px;
        }
        .login-actions .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 0;
        }
        .form-check input[type="checkbox"] {
            accent-color: #818cf8;
            width: 18px;
            height: 18px;
        }
        .form-check label {
            color: #cbd5e1;
            font-size: 0.88rem;
            cursor: pointer;
        }
        .forgot-link {
            color: #93c5fd;
            font-size: 0.88rem;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-login {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #6366f1, #0ea5e9);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 18px 40px rgba(56,189,248,0.2);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 48px rgba(56,189,248,0.24);
        }
        .helper-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
            color: #94a3b8;
            font-size: 0.86rem;
        }
        .helper-links a { color: #c7d2fe; text-decoration: none; }
        .helper-links a:hover { text-decoration: underline; }
        .error-msg {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(248,113,113,0.12);
            border: 1px solid rgba(248,113,113,0.2);
            color: #fecaca;
        }
        .login-note {
            font-size: 0.82rem;
            color: #94a3b8;
            margin-top: 26px;
            line-height: 1.6;
        }
        @media (max-width: 900px) {
            .page-shell { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .login-panel { padding: 28px 22px; }
            .hero-panel h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <section class="hero-panel">
            <h1>Welcome to <span style="color: #1e40af;">GyanKosh Smart Knowledge Management System</span></h1>
            <p>Sign in to access your personalized research recommendations, smart circulation tools, and library analytics. Your academic dashboard awaits.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <span><i class="bi bi-lightning-charge-fill"></i></span>
                    <div>
                        <strong>Fast access</strong>
                        <small>Login securely with your role-specific account.</small>
                    </div>
                </div>
                <div class="feature-item">
                    <span><i class="bi bi-chat-dots-fill"></i></span>
                    <div>
                        <strong>AI chatbot support</strong>
                        <small>Ask questions, search smartly, and get personalized results.</small>
                    </div>
                </div>
                <div class="feature-item">
                    <span><i class="bi bi-shield-lock-fill"></i></span>
                    <div>
                        <strong>Secure sessions</strong>
                        <small>Session protection, email verification, and role-aware access.</small>
                    </div>
                </div>
            </div>
        </section>

        <section class="login-panel">
            <h2>Sign in to your account</h2>
            <p>Use your institutional email and select the role you belong to.</p>

            @if($errors->any())
                <div class="error-msg">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@university.edu" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label for="role">Login as</label>
                    <select id="role" name="role" required>
                        <option value="">Select role</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="librarian" {{ old('role') == 'librarian' ? 'selected' : '' }}>Librarian</option>
                        <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                        <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                </div>
                <div class="login-actions">
                    <label class="form-check">
                        <input type="checkbox" id="remember" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div class="helper-links">
                <span>New here? <a href="{{ route('register') }}">Create an account</a></span>
                <span>Need help? <a href="mailto:support@library.local">Contact support</a></span>
            </div>

            <!-- <p class="login-note">Demo login accounts are available for admin, librarian, faculty and student roles. Use the supplied email and password to explore the system.</p> -->
        </section>
    </div>
</body>
</html>