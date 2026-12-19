<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email — GyanKosh Smart Knowledge Management</title>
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
        .card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 10px 35px -10px rgba(0,0,0,0.06);
            padding: 40px 34px;
            text-align: center;
        }
        .brand-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
        .brand h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .brand p { font-size: 0.88rem; color: #64748b; line-height: 1.6; }
        .message {
            margin: 20px 0;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 0.88rem;
            line-height: 1.5;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #059669;
            font-weight: 500;
        }
        .button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
            transition: all 0.2s;
            font-family: inherit;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79,70,229,0.4);
        }
        .footer-link {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
        }
        .footer-link a { color: #64748b; text-decoration: none; font-weight: 500; }
        .footer-link a:hover { color: #dc2626; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-envelope-check-fill"></i>
            </div>
            <h1>Verify Your Email</h1>
            <p>Please confirm your institutional email to complete your registration.</p>
        </div>
        @if (session('status') == 'verification-link-sent')
            <div class="message success">
                <i class="bi bi-check-circle-fill me-1"></i> A fresh verification link has been sent to your email address.
            </div>
        @endif
        <div class="message">
            Check your inbox for a message with a verification link. If you didn't receive it, click below to resend.
        </div>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="button">Resend Verification Email</button>
        </form>
        <div class="footer-link">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left me-1"></i> Sign Out
            </a>
        </div>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
    </div>
</body>
</html>
