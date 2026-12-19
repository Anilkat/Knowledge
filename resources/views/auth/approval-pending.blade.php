<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Pending — GyanKosh Smart Knowledge Management</title>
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
            width: min(100%, 600px);
            display: flex;
            flex-direction: column;
            gap: 24px;
            align-items: center;
            text-align: center;
        }
        .status-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 10px 35px -10px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }
        .status-icon {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
            font-size: 2.4rem;
            margin-bottom: 20px;
        }
        .status-icon.rejected {
            background: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }
        .status-panel h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }
        .status-panel p {
            color: #475569;
            margin-bottom: 28px;
            line-height: 1.7;
            font-size: 0.96rem;
        }
        .btn-action {
            display: inline-block;
            padding: 12px 28px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .btn-action:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <section class="status-panel">
            @if($user->approval_status === 'rejected')
                <div class="status-icon rejected">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <h2>Account Registration Rejected</h2>
                <p>Hello <strong>{{ $user->name }}</strong>, your account registration was reviewed and not approved by the library administration.<br>
                @if($user->rejection_reason)
                    <strong style="color: #dc2626;">Reason:</strong> {{ $user->rejection_reason }}
                @endif
                </p>
            @else
                <div class="status-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h2>Account Pending Review</h2>
                <p>Hello <strong>{{ $user->name }}</strong>, your account registration was received successfully. An administrator must review and approve your account before you can log in. This typically takes up to 24 hours.</p>
            @endif
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-action">Sign Out</button>
            </form>
        </section>
    </div>
</body>
</html>
