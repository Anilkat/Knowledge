<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email — Knowledge AI Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0f0f1a; color: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        body::before { content: ''; position: fixed; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(ellipse at 30% 40%, rgba(99,102,241,0.12) 0%, transparent 50%), radial-gradient(ellipse at 70% 60%, rgba(6,214,160,0.08) 0%, transparent 50%); z-index: -1; }
        .card { width: 100%; max-width: 460px; background: rgba(25,25,40,0.75); border: 1px solid rgba(255,255,255,0.08); border-radius: 22px; backdrop-filter: blur(20px); box-shadow: 0 16px 48px rgba(0,0,0,0.5); padding: 38px; }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand h1 { font-size: 1.5rem; font-weight: 800; background: linear-gradient(135deg, #818cf8, #06d6a0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .brand p { font-size: 0.84rem; color: #94a3b8; margin-top: 6px; }
        .message { margin-bottom: 18px; padding: 14px 16px; border-radius: 12px; font-size: 0.92rem; }
        .success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.25); color: #dcfce7; }
        .button { width: 100%; padding: 13px; background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; border-radius: 12px; color: white; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .footer-link { text-align: center; margin-top: 14px; font-size: 0.84rem; color: #94a3b8; }
        .footer-link a { color: #818cf8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h1>Email Verification Required</h1>
            <p>Please verify your email address before continuing.</p>
        </div>
        @if (session('status') == 'verification-link-sent')
            <div class="message success">A new verification link has been sent to your email address.</div>
        @endif
        <div class="message">
            Check your inbox for an email with a verification link. If you did not receive it,
            click the button below to resend the link.
        </div>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="button">Resend Verification Email</button>
        </form>
        <div class="footer-link">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
    </div>
</body>
</html>
