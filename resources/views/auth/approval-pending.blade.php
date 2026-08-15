<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Pending — Knowledge AI Library</title>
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
            width: min(100%, 640px);
            display: flex;
            flex-direction: column;
            gap: 32px;
            align-items: center;
            text-align: center;
        }
        .status-panel {
            background: rgba(15,23,42,0.92);
            border: 1px solid rgba(148,163,184,0.12);
            border-radius: 30px;
            padding: 48px;
            box-shadow: 0 28px 80px rgba(15,23,42,0.35);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .status-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(251,191,36,0.18);
            color: #fbbf24;
            font-size: 2.5rem;
            margin-bottom: 24px;
        }
        .status-panel h2 {
            font-size: 1.8rem;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }
        .status-panel p {
            color: #cbd5e1;
            margin-bottom: 32px;
            line-height: 1.8;
            font-size: 1.05rem;
        }
        .btn-action {
            display: inline-block;
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            background: rgba(255,255,255,0.1);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-action:hover {
            background: rgba(255,255,255,0.15);
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <section class="status-panel">
            <div class="status-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <h2>Account Pending Approval</h2>
            @if($user->approval_status === 'rejected')
                <p style="color: #fca5a5;">Your account registration was rejected by the administration.<br>
                @if($user->rejection_reason)
                    <strong>Reason:</strong> {{ $user->rejection_reason }}
                @endif
                </p>
            @else
                <p>Hello <strong>{{ $user->name }}</strong>, your account registration was successful. However, before you can access the system, an administrator must review and approve your account. This process usually takes up to 24 hours.</p>
            @endif
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-action">Sign Out</button>
            </form>
        </section>
    </div>
</body>
</html>
