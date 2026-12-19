<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — GyanKosh Smart Knowledge Management</title>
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
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 10px 35px -10px rgba(0,0,0,0.06);
            padding: 38px 32px;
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
            font-size: 22px;
            margin-bottom: 12px;
        }
        .brand h1 { font-size: 1.4rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .brand p { font-size: 0.86rem; color: #64748b; line-height: 1.5; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-group input {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 12px 14px;
            color: #0f172a;
            font-size: 0.92rem;
            font-family: inherit;
            font-weight: 500;
            transition: all 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(79,70,229,0.12);
        }
        .btn-primary {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.96rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
            font-family: inherit;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79,70,229,0.4);
            background: linear-gradient(135deg, #4338ca, #4f46e5);
        }
        .message { margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; font-size: 0.86rem; }
        .success { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); color: #059669; }
        .warning { background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.25); color: #b45309; }
        .error { background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); color: #dc2626; }
        .dev-box { margin-top: 16px; padding: 14px; background: #f1f5f9; border: 1px dashed #94a3b8; border-radius: 12px; font-size: 0.82rem; color: #334155; }
        .dev-box a.dev-btn { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; background: #4f46e5; color: #ffffff; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.82rem; transition: opacity 0.2s; }
        .dev-box a.dev-btn:hover { opacity: 0.9; }
        .footer-link { text-align: center; margin-top: 18px; font-size: 0.85rem; padding-top: 16px; border-top: 1px solid #e2e8f0; }
        .footer-link a { color: #4f46e5; text-decoration: none; font-weight: 600; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-key-fill"></i>
            </div>
            <h1>Reset Password</h1>
            <p>Enter your registered email address to receive a secure password recovery link.</p>
        </div>

        @if (session('status'))
            <div class="message success">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
            </div>
        @endif

        @if (session('mail_warning'))
            <div class="message warning">
                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('mail_warning') }}
            </div>
        @endif

        @if (session('reset_url'))
            <div class="dev-box">
                <div style="font-weight: 700; margin-bottom: 4px; color: #1e293b;">
                    <i class="bi bi-link-45deg me-1"></i> Local Dev Reset Link (SMTP Not Configured):
                </div>
                <div style="word-break: break-all; color: #64748b; margin-bottom: 8px;">
                    {{ session('reset_url') }}
                </div>
                <div style="font-size: 0.76rem; color: #94a3b8; margin-bottom: 8px;">
                    To deliver live emails straight to your Gmail inbox, add your 16-character Google App Password in <code>.env</code>.
                </div>
                <a href="{{ session('reset_url') }}" class="dev-btn">
                    <span>Open Reset Password Page</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif

        @if ($errors->any())
            <div class="message error" style="margin-top: 12px;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" style="margin-top: 16px;">
            @csrf
            <div class="form-group">
                <label for="email">Registered Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your-email@domain.com" required autofocus>
            </div>
            <button type="submit" class="btn-primary">Send Reset Link</button>
        </form>
        <div class="footer-link">
            <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i> Return to login</a>
        </div>
    </div>
</body>
</html>
