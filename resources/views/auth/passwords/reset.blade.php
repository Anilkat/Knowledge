<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password — Knowledge AI Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0f0f1a; color: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        body::before { content: ''; position: fixed; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(ellipse at 30% 40%, rgba(99,102,241,0.12) 0%, transparent 50%), radial-gradient(ellipse at 70% 60%, rgba(6,214,160,0.08) 0%, transparent 50%); z-index: -1; }
        .card { width: 100%; max-width: 420px; background: rgba(25,25,40,0.75); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 16px 48px rgba(0,0,0,0.5); padding: 36px; }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand h1 { font-size: 1.5rem; font-weight: 800; background: linear-gradient(135deg, #818cf8, #06d6a0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .brand p { font-size: 0.84rem; color: #94a3b8; margin-top: 6px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 6px; }
        .form-group input { width: 100%; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 12px 14px; color: #f1f5f9; font-size: 0.9rem; }
        .form-group input:focus { outline: none; border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .btn-primary { width: 100%; padding: 13px; background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; border-radius: 12px; color: white; font-weight: 700; cursor: pointer; }
        .message { margin-bottom: 18px; padding: 12px 14px; border-radius: 12px; font-size: 0.9rem; }
        .error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.2); color: #fecaca; }
        .footer-link { text-align: center; margin-top: 16px; font-size: 0.84rem; color: #94a3b8; }
        .footer-link a { color: #818cf8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h1>Create New Password</h1>
            <p>Set a new password for your account.</p>
        </div>
        @if ($errors->any())
            <div class="message error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn-primary">Reset Password</button>
        </form>
        <div class="footer-link">
            <a href="{{ route('login') }}">Back to login</a>
        </div>
    </div>
</body>
</html>
