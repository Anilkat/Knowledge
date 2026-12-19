<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $__pageTitle = $__env->yieldContent('title') ?: $__env->yieldContent('page-title');
    @endphp
    <title>{{ $__pageTitle ?: 'Smart Library' }} — Knowledge AI Library</title>
    <meta name="description" content="Hybrid AI-Based Recommendation and NLP Chatbot Framework for Smart Academic Libraries">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @livewireStyles
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #4338ca;
            --accent: #06d6a0;
            --accent-glow: rgba(6, 214, 160, 0.3);
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --info: #3b82f6;

            --bg-body: #f0f2f5;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-card-hover: #f8fafc;
            --bg-glass: rgba(255, 255, 255, 0.85);
            --bg-input: #f8fafc;
            --border-subtle: #e2e8f0;
            --border-glow: rgba(99, 102, 241, 0.35);

            /* Aliases kept for compatibility with views migrated from layouts.admin */
            --glass: var(--bg-glass);
            --card-bg: var(--bg-card);

            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #94a3b8;

            --sidebar-width: 260px;
            --radius: 18px;
            --radius-sm: 12px;
            --shadow-card: 0 4px 16px rgba(0, 0, 0, 0.03);
            --shadow-glow: 0 0 20px rgba(99, 102, 241, 0.12);
        }

        [data-theme="light"] {
            --bg-body: #f0f2f5;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-card-hover: #f8fafc;
            --bg-glass: rgba(255, 255, 255, 0.85);
            --bg-input: #f8fafc;
            --border-subtle: #e2e8f0;
            --border-glow: rgba(99, 102, 241, 0.35);

            --glass: var(--bg-glass);
            --card-bg: var(--bg-card);
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --shadow-card: 0 4px 16px rgba(0, 0, 0, 0.03);
            --shadow-glow: 0 0 20px rgba(99, 102, 241, 0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Background gradient mesh */
        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 20% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(6, 214, 160, 0.06) 0%, transparent 50%),
                        radial-gradient(ellipse at 50% 80%, rgba(239, 68, 68, 0.04) 0%, transparent 50%);
            z-index: -1;
            animation: meshFloat 20s ease-in-out infinite alternate;
        }

        @keyframes meshFloat {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-30px, -20px) rotate(3deg); }
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-subtle);
            backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .sidebar-brand h2 {
            font-size: 1.15rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .sidebar-brand small {
            font-size: 0.7rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 12px; overflow-y: auto; }

        .nav-section {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            padding: 16px 12px 6px;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .nav-link:hover {
            background: rgba(79, 70, 229, 0.05);
            color: var(--primary);
        }

        .nav-link.active {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        .nav-link i { font-size: 1.1rem; width: 22px; text-align: center; }

        /* Collapsible sub-menus */
        .nav-submenu {
            display: none;
            list-style: none;
            padding: 2px 0 6px;
            margin: 0;
        }
        .nav-submenu.show { display: block; }

        .nav-submenu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px 8px 40px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-submenu-link:hover { color: var(--primary); background: rgba(79, 70, 229, 0.05); }
        .nav-submenu-link.active {
            color: var(--primary);
            background: rgba(79, 70, 229, 0.08);
            font-weight: 600;
        }
        .nav-submenu-link i { font-size: 0.9rem; width: 18px; text-align: center; }

        .nav-toggle { cursor: pointer; }
        .nav-toggle-chevron {
            margin-left: auto;
            transition: transform 0.2s ease;
            font-size: 0.75rem;
            opacity: 0.7;
        }
        .nav-toggle-chevron.rotated { transform: rotate(90deg); }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 32px;
            backdrop-filter: blur(12px);
            background: var(--bg-glass);
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-bar h1 {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .top-actions { display: flex; align-items: center; gap: 12px; }

        .btn-theme-toggle {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-theme-toggle:hover { color: var(--primary-light); border-color: var(--border-glow); }

        .page-content { padding: 28px 32px; }

        /* Cards */
        .card,
        .glass-card,
        .content-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            transition: all 0.25s ease;
        }

        .glass-card:hover,
        .content-card:hover {
            box-shadow: 0 10px 24px -4px rgba(99, 102, 241, 0.1);
            border-color: rgba(99, 102, 241, 0.25);
            transform: translateY(-2px);
        }
        .glass-card .card-body,
        .content-card { padding: 24px; margin-bottom: 20px; }

        /* Generic & DataTables Styling */
        .datatable-wrapper {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }
        .datatable-wrapper table,
        .table {
            color: var(--text-primary);
            margin-bottom: 0;
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-primary);
            --bs-table-hover-bg: rgba(99, 102, 241, 0.04);
            --bs-table-border-color: #f1f5f9;
        }
        .datatable-wrapper thead th,
        .table thead th {
            background: rgba(99, 102, 241, 0.05);
            border-bottom: 1px solid var(--border-subtle);
            padding: 13px 18px;
            font-weight: 700;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
        }
        .datatable-wrapper tbody td,
        .table tbody td {
            padding: 13px 18px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: 0.88rem;
            color: var(--text-primary);
        }
        .datatable-wrapper tbody tr:last-child td,
        .table tbody tr:last-child td { border-bottom: none; }
        .datatable-wrapper tbody tr:hover,
        .table tbody tr:hover { background: rgba(99, 102, 241, 0.04); }

        /* Modals & Dropdowns */
        .modal-content {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            color: var(--text-primary);
        }
        .modal-header, .modal-footer {
            border-color: var(--border-subtle);
        }
        .dropdown-menu {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.07);
        }
        .dropdown-item {
            color: var(--text-primary);
            font-size: 0.85rem;
            padding: 8px 16px;
        }
        .dropdown-item:hover {
            background: rgba(79, 70, 229, 0.07);
            color: var(--primary);
        }

        /* Centered stat card */
        .stat-card:not(.glass-card) {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-card);
            transition: all 0.3s ease;
        }
        .stat-card:not(.glass-card):hover {
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 10px 24px -4px rgba(99, 102, 241, 0.1);
        }

        /* Status badges */
        .badge-success { background: rgba(16, 185, 129, 0.12); color: #059669; font-weight: 600; }
        .badge-warning { background: rgba(245, 158, 11, 0.12); color: #d97706; font-weight: 600; }
        .badge-danger  { background: rgba(239, 68, 68, 0.12); color: #dc2626; font-weight: 600; }
        .badge-info    { background: rgba(79, 70, 229, 0.12); color: #4f46e5; font-weight: 600; }

        /* Stats Cards */
        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            border-radius: 50%;
            opacity: 0.1;
        }

        .stat-card.primary::before { background: var(--primary); }
        .stat-card.accent::before { background: var(--accent); }
        .stat-card.warning::before { background: var(--warning); }
        .stat-card.danger::before { background: var(--danger); }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 16px;
        }

        .stat-icon.primary { background: rgba(99,102,241,0.15); color: var(--primary-light); }
        .stat-icon.accent { background: rgba(6,214,160,0.15); color: var(--accent); }
        .stat-icon.warning { background: rgba(245,158,11,0.15); color: var(--warning); }
        .stat-icon.danger { background: rgba(239,68,68,0.15); color: var(--danger); }
        .stat-icon.info { background: rgba(59,130,246,0.15); color: var(--info); }

        .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; letter-spacing: -1px; }
        .stat-label { font-size: 0.78rem; color: var(--text-muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Tables */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background: var(--bg-glass);
            border-bottom: 1px solid var(--border-subtle);
            padding: 12px 16px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .table-modern tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.88rem;
            vertical-align: middle;
        }

        .table-modern tbody tr:hover { background: var(--bg-glass); }

        /* Badges */
        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-available { background: rgba(16,185,129,0.15); color: #34d399; }
        .badge-issued { background: rgba(59,130,246,0.15); color: #60a5fa; }
        .badge-overdue { background: rgba(239,68,68,0.15); color: #f87171; }
        .badge-returned { background: rgba(148,163,184,0.15); color: #94a3b8; }
        .badge-pending { background: rgba(245,158,11,0.15); color: #fbbf24; }
        .badge-reserved, .badge-hold { background: rgba(99,102,241,0.18); color: #818cf8; border: 1px solid rgba(99,102,241,0.3); }
        .badge-fulfilled, .badge-completed { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
        .badge-cancelled { background: rgba(148,163,184,0.15); color: #94a3b8; }

        /* Buttons */
        .btn-primary-glow {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            padding: 10px 22px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
        }

        .btn-primary-glow:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,0.45);
            color: white;
        }

        .btn-accent-glow {
            background: linear-gradient(135deg, var(--accent), #059669);
            border: none; color: white;
            padding: 10px 22px;
            border-radius: var(--radius-sm);
            font-weight: 600; font-size: 0.85rem;
            cursor: pointer; transition: all 0.3s;
            box-shadow: 0 4px 14px var(--accent-glow);
        }

        .btn-accent-glow:hover { transform: translateY(-1px); color: white; }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-ghost:hover { border-color: var(--primary-light); color: var(--primary-light); }

        /* Search bar */
        .search-wrapper {
            position: relative;
        }

        .search-wrapper input {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 10px 16px 10px 42px;
            color: var(--text-primary);
            font-size: 0.88rem;
            width: 100%;
            transition: all 0.2s;
        }

        .search-wrapper input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }

        .search-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        /* Forms */
        .form-control, .form-select {
            background: var(--bg-input) !important;
            border: 1px solid var(--border-subtle) !important;
            color: var(--text-primary) !important;
            border-radius: var(--radius-sm) !important;
            padding: 10px 14px !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light) !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1) !important;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        /* Alerts */
        .alert-glass {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 14px 20px;
            font-size: 0.88rem;
            backdrop-filter: blur(12px);
        }

        .alert-glass.success { border-left: 4px solid var(--success); }
        .alert-glass.error { border-left: 4px solid var(--danger); }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.5s ease forwards;
        }

        .animate-in:nth-child(2) { animation-delay: 0.1s; }
        .animate-in:nth-child(3) { animation-delay: 0.15s; }
        .animate-in:nth-child(4) { animation-delay: 0.2s; }

        /* Chatbot Floating */
        .chatbot-fab {
            position: fixed;
            bottom: 24px; right: 24px;
            width: 56px; height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 6px 24px rgba(99,102,241,0.4);
            z-index: 2000;
            transition: all 0.3s;
            border: none;
        }

        .chatbot-fab:hover { transform: scale(1.08); box-shadow: 0 8px 32px rgba(99,102,241,0.5); }

        .chatbot-panel {
            position: fixed;
            bottom: 90px; right: 24px;
            width: 380px; max-height: 520px;
            background: var(--bg-sidebar);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            box-shadow: 0 16px 48px rgba(0,0,0,0.5);
            z-index: 2000;
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .chatbot-panel.open { display: flex; animation: fadeInUp 0.3s ease; }

        .chatbot-header {
            padding: 16px 20px;
            background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(6,214,160,0.05));
            border-bottom: 1px solid var(--border-subtle);
            display: flex; align-items: center; gap: 10px;
        }

        .chatbot-header h5 {
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0;
        }

        .chatbot-messages {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            max-height: 340px;
        }

        .chat-msg {
            margin-bottom: 12px;
            display: flex;
        }

        .chat-msg.user { justify-content: flex-end; }

        .chat-bubble {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 0.85rem;
            line-height: 1.5;
            white-space: pre-line;
        }

        .chat-msg.bot .chat-bubble {
            background: var(--bg-glass);
            border: 1px solid var(--border-subtle);
            border-top-left-radius: 4px;
        }

        .chat-msg.user .chat-bubble {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-bottom-right-radius: 4px;
        }

        .chatbot-input {
            padding: 12px 16px;
            border-top: 1px solid var(--border-subtle);
            display: flex; gap: 8px;
        }

        .chatbot-input input {
            flex: 1;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 8px 16px;
            color: var(--text-primary);
            font-size: 0.85rem;
        }

        .chatbot-input input:focus { outline: none; border-color: var(--primary-light); }

        .chatbot-input button {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            width: 38px; height: 38px;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }

        /* Collapsed Sidebar */
        @media (min-width: 769px) {
            .sidebar.collapsed { width: 70px; }
            .sidebar.collapsed .sidebar-brand small,
            .sidebar.collapsed .nav-section,
            .sidebar.collapsed .nav-link span,
            .sidebar.collapsed .nav-toggle-chevron,
            .sidebar.collapsed .nav-submenu,
            .sidebar.collapsed .badge { display: none !important; }
            .sidebar.collapsed .nav-link { text-align: center; justify-content: center; padding: 12px 0; }
            .sidebar.collapsed ~ .main-content { margin-left: 70px; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .page-content { padding: 16px; }
            .top-bar { padding: 12px 16px; }
            .chatbot-panel { width: calc(100vw - 32px); right: 16px; }
        }
    </style>

    @yield('extra-css')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <div>
                <h2 class="mb-0"><i class="bi bi-book-half"></i> GyanKosh</h2>
                <small>Smart Knowledge Management</small>
            </div>
            <button class="btn btn-sm text-white-50 text-hover-white d-none d-md-block p-0 border-0 background-none ms-2" onclick="document.getElementById('sidebar').classList.toggle('collapsed')" title="Toggle Sidebar Alignment" style="font-size: 1.1rem; opacity: 0.7;">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            @if(Auth::user()?->hasRole('admin'))
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}" class="nav-link nav-toggle {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#users-menu">
                <i class="bi bi-people"></i> Users
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('admin.users.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="users-menu">
                <li><a href="{{ route('admin.users.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"><i class="bi bi-person-check"></i> All Users</a></li>
                <li><a href="{{ route('admin.users.pending') }}" class="nav-submenu-link {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i> Pending Approvals</a></li>
            </ul>

            <a href="{{ route('books.index') }}" class="nav-link nav-toggle {{ request()->routeIs('books.*', 'circulation.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#library-menu">
                <i class="bi bi-journal-richtext"></i> Catalog &amp; Circulation
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('books.*', 'circulation.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('books.*', 'circulation.*') ? 'show' : '' }}" id="library-menu">
                <li><a href="{{ route('books.index') }}" class="nav-submenu-link {{ request()->routeIs('books.index', 'books.show') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> Book Catalog</a></li>
                <li><a href="{{ route('books.create') }}" class="nav-submenu-link {{ request()->routeIs('books.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Add Book</a></li>
                <li><a href="{{ route('circulation.index') }}" class="nav-submenu-link {{ request()->routeIs('circulation.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Circulation</a></li>
                <li><a href="{{ route('admin.categories.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a></li>
                <li><a href="{{ route('admin.author.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.author.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Author</a></li>
                <li><a href="{{ route('admin.publisher.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.publisher.*') ? 'active' : '' }}"><i class="bi bi-building"></i> Publisher</a></li>
                <li><a href="{{ route('admin.location.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.location.*') ? 'active' : '' }}"><i class="bi bi-geo-alt"></i> Storage Locations</a></li>
            </ul>

            <a href="{{ route('project.index') }}" class="nav-link nav-toggle {{ request()->routeIs('project.*', 'research.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#research-menu">
                <i class="bi bi-file-earmark-text"></i> Project Reports
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('project.*', 'research.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('project.*', 'research.*') ? 'show' : '' }}" id="research-menu">
                <li><a href="{{ route('project.index') }}" class="nav-submenu-link {{ request()->routeIs('project.index', 'project.show', 'research.index', 'research.show') ? 'active' : '' }}"><i class="bi bi-collection"></i> All Project Reports</a></li>
                <li><a href="{{ route('project.create') }}" class="nav-submenu-link {{ request()->routeIs('project.create', 'research.create') ? 'active' : '' }}"><i class="bi bi-upload"></i> Upload Project</a></li>
            </ul>

            <a href="{{ route('admin.reports.issues') }}" class="nav-link nav-toggle {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#reports-menu">
                <i class="bi bi-bar-chart-line"></i> Reports
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('admin.reports.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reports-menu">
                <li><a href="{{ route('admin.reports.issues') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.issues') ? 'active' : '' }}"><i class="bi bi-file-text"></i> Issues</a></li>
                <li><a href="{{ route('admin.reports.overdue') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.overdue') ? 'active' : '' }}"><i class="bi bi-exclamation-circle"></i> Overdue</a></li>
                <li><a href="{{ route('admin.reports.popular') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.popular') ? 'active' : '' }}"><i class="bi bi-star"></i> Popular Books</a></li>
                <li><a href="{{ route('admin.reports.members') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.members') ? 'active' : '' }}"><i class="bi bi-activity"></i> Member Activity</a></li>
                <li><a href="{{ route('admin.reports.inventory') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Inventory</a></li>
                <li><a href="{{ route('admin.reports.fines') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.fines') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i> Fines</a></li>
            </ul>

            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>

            @elseif(Auth::user()?->hasRole('librarian'))
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>

            <!-- Book Catalog -->
            <a href="{{ route('books.index') }}" class="nav-link nav-toggle {{ request()->routeIs('books.*', 'admin.categories.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#librarian-catalog-menu">
                <i class="bi bi-journal-richtext"></i> <span>Book Catalog</span>
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('books.*', 'admin.categories.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('books.*', 'admin.categories.*') ? 'show' : '' }}" id="librarian-catalog-menu">
                <li><a href="{{ route('books.index') }}" class="nav-submenu-link {{ request()->routeIs('books.index') ? 'active' : '' }}"><i class="bi bi-book"></i> All Books</a></li>
                <li><a href="{{ route('books.create') }}" class="nav-submenu-link {{ request()->routeIs('books.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Add Book</a></li>
                <li><a href="{{ route('admin.categories.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a></li>
            </ul>

            <!-- Circulation -->
            <a href="{{ route('circulation.index') }}" class="nav-link nav-toggle {{ request()->routeIs('circulation.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#librarian-circulation-menu">
                <i class="bi bi-arrow-left-right"></i> <span>Circulation</span>
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('circulation.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('circulation.*') ? 'show' : '' }}" id="librarian-circulation-menu">
                <li><a href="{{ route('circulation.index') }}" class="nav-submenu-link {{ request()->routeIs('circulation.index') && request('tab') !== 'reservations' ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Issue &amp; Return</a></li>
                <li><a href="{{ route('circulation.index', ['tab' => 'reservations']) }}" class="nav-submenu-link {{ request('tab') === 'reservations' ? 'active' : '' }}"><i class="bi bi-bookmark-star"></i> Book Reservations</a></li>
                <li><a href="{{ route('admin.reports.overdue') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.overdue') ? 'active' : '' }}"><i class="bi bi-exclamation-triangle"></i> Overdue Items</a></li>
            </ul>

            <!-- Project Reports -->
            <a href="{{ route('project.index') }}" class="nav-link nav-toggle {{ request()->routeIs('project.*', 'research.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#librarian-research-menu">
                <i class="bi bi-file-earmark-text"></i> <span>Project Reports</span>
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('project.*', 'research.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('project.*', 'research.*') ? 'show' : '' }}" id="librarian-research-menu">
                <li><a href="{{ route('project.index') }}" class="nav-submenu-link {{ request()->routeIs('project.index', 'research.index') ? 'active' : '' }}"><i class="bi bi-collection"></i> All Projects</a></li>
                <li><a href="{{ route('project.create') }}" class="nav-submenu-link {{ request()->routeIs('project.create', 'research.create') ? 'active' : '' }}"><i class="bi bi-upload"></i> Upload Project</a></li>
            </ul>

            <!-- Reports -->
            <a href="{{ route('admin.reports.issues') }}" class="nav-link nav-toggle {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#librarian-reports-menu">
                <i class="bi bi-bar-chart-line"></i> <span>Reports</span>
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('admin.reports.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="librarian-reports-menu">
                <li><a href="{{ route('admin.reports.issues') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.issues') ? 'active' : '' }}"><i class="bi bi-file-text"></i> Issue Report</a></li>
                <li><a href="{{ route('admin.reports.overdue') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.overdue') ? 'active' : '' }}"><i class="bi bi-exclamation-circle"></i> Overdue Report</a></li>
                <li><a href="{{ route('admin.reports.inventory') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Inventory Report</a></li>
                <li><a href="{{ route('admin.reports.members') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.members') ? 'active' : '' }}"><i class="bi bi-activity"></i> Member Activity</a></li>
            </ul>

            <!-- Profile -->
            <a href="{{ route('librarian.profile') }}" class="nav-link {{ request()->routeIs('librarian.profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> <span>Profile</span>
            </a>

            @elseif(Auth::user()?->hasRole('staff') || Auth::user()?->hasRole('faculty') || Auth::user()?->staff || Auth::user()?->faculty)
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> <span>Dashboard</span>
            </a>
            
            <!-- Courses -->
            <a href="{{ route('staff.courses.index') }}" class="nav-link {{ request()->routeIs('staff.courses.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> <span>My Courses</span>
            </a>

            <!-- Students -->
            <a href="{{ route('staff.students.index') }}" class="nav-link {{ request()->routeIs('staff.students.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> <span>Students</span>
            </a>
        
            <!-- Learning Resources -->
            <a href="{{ route('staff.resources.index') }}" class="nav-link {{ request()->routeIs('staff.resources.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> <span>Learning Resources</span>
            </a>
        
            <!-- Assignments -->
            <a href="{{ route('staff.assignments.index') }}" class="nav-link {{ request()->routeIs('staff.assignments.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> <span>Assignments</span>
            </a>

            <!-- Digital Library Catalog -->
            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="bi bi-book-half"></i> <span>Book Catalog</span>
            </a>

            <!-- Research Repository -->
            <a href="{{ route('project.index') }}" class="nav-link {{ request()->routeIs('project.*', 'research.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> <span>Project Reports</span>
            </a>

            <!-- Staff Profile -->
            <a href="{{ route('staff.profile') }}" class="nav-link {{ request()->routeIs('staff.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> <span>My Profile</span>
            </a>
            @elseif(Auth::user()?->hasRole('student') || Auth::user()?->student)
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> <span>Dashboard</span>
            </a>

            <!-- My Academic Program -->
            <a href="{{ route('student.program.index') }}" class="nav-link {{ request()->routeIs('student.program.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> <span>My Program</span>
            </a>


            <!-- Book Catalog -->
            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="bi bi-journal-album"></i> <span>Book Catalog</span>
            </a>

            <!-- Borrowed Books -->
            <a href="{{ route('student.library.borrowed') }}" class="nav-link {{ request()->routeIs('student.library.borrowed') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> <span>Borrowed Books</span>
            </a>

            <!-- Study Resources -->
            <a href="{{ route('student.study-resources.index') }}" class="nav-link {{ request()->routeIs('student.study-resources.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> <span>Study Resources</span>
            </a>

            <!-- Assignments -->
            <a href="{{ route('student.assignments.index') }}" class="nav-link {{ request()->routeIs('student.assignments.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> <span>Assignments</span>
            </a>

            <!-- Project Reports -->
            <a href="{{ route('project.index') }}" class="nav-link {{ request()->routeIs('project.*', 'research.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> <span>Project Reports</span>
            </a>

            <!-- My Profile -->
            <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> <span>My Profile</span>
            </a>

            @else
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            @if(Auth::user()?->hasRole('admin'))
            <a href="{{ route('admin.users.index') }}" class="nav-link nav-toggle {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#users-menu">
                <i class="bi bi-people"></i> Users
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('admin.users.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="users-menu">
                <li><a href="{{ route('admin.users.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"><i class="bi bi-person-check"></i> All Users</a></li>
                <li><a href="{{ route('admin.users.pending') }}" class="nav-submenu-link {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i> Pending Approvals</a></li>
            </ul>
            @endif

            <a href="{{ route('books.index') }}" class="nav-link nav-toggle {{ request()->routeIs('books.*', 'circulation.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#library-menu">
                <i class="bi bi-journal-richtext"></i> Catalog &amp; Circulation
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('books.*', 'circulation.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('books.*', 'circulation.*') ? 'show' : '' }}" id="library-menu">
                <li><a href="{{ route('books.index') }}" class="nav-submenu-link {{ request()->routeIs('books.index', 'books.show') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> Book Catalog</a></li>
                <li><a href="{{ route('books.create') }}" class="nav-submenu-link {{ request()->routeIs('books.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Add Book</a></li>
                <li><a href="{{ route('circulation.index') }}" class="nav-submenu-link {{ request()->routeIs('circulation.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Circulation</a></li>
                @if(Auth::user()?->hasRole('admin'))
                <li><a href="{{ route('admin.categories.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a></li>
                <li><a href="{{ route('admin.author.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.author.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Author</a></li>
                <li><a href="{{ route('admin.publisher.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.publisher.*') ? 'active' : '' }}"><i class="bi bi-building"></i> Publisher</a></li>
                <li><a href="{{ route('admin.location.index') }}" class="nav-submenu-link {{ request()->routeIs('admin.location.*') ? 'active' : '' }}"><i class="bi bi-geo-alt"></i> Storage Locations</a></li>
                @endif
            </ul>

            <a href="{{ route('project.index') }}" class="nav-link nav-toggle {{ request()->routeIs('project.*', 'research.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#research-menu">
                <i class="bi bi-file-earmark-text"></i> Project Reports
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('project.*', 'research.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('project.*', 'research.*') ? 'show' : '' }}" id="research-menu">
                <li><a href="{{ route('project.index') }}" class="nav-submenu-link {{ request()->routeIs('project.index', 'project.show', 'research.index', 'research.show') ? 'active' : '' }}"><i class="bi bi-collection"></i> All Project Reports</a></li>
                <li><a href="{{ route('project.create') }}" class="nav-submenu-link {{ request()->routeIs('project.create', 'research.create') ? 'active' : '' }}"><i class="bi bi-upload"></i> Upload Project</a></li>
            </ul>

            @if(Auth::user()?->hasRole('admin'))
            <a href="{{ route('admin.reports.issues') }}" class="nav-link nav-toggle {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#reports-menu">
                <i class="bi bi-bar-chart-line"></i> Reports
                <i class="bi bi-chevron-right nav-toggle-chevron {{ request()->routeIs('admin.reports.*') ? 'rotated' : '' }}"></i>
            </a>
            <ul class="nav-submenu {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reports-menu">
                <li><a href="{{ route('admin.reports.issues') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.issues') ? 'active' : '' }}"><i class="bi bi-file-text"></i> Issues</a></li>
                <li><a href="{{ route('admin.reports.overdue') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.overdue') ? 'active' : '' }}"><i class="bi bi-exclamation-circle"></i> Overdue</a></li>
                <li><a href="{{ route('admin.reports.popular') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.popular') ? 'active' : '' }}"><i class="bi bi-star"></i> Popular Books</a></li>
                <li><a href="{{ route('admin.reports.members') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.members') ? 'active' : '' }}"><i class="bi bi-activity"></i> Member Activity</a></li>
                <li><a href="{{ route('admin.reports.inventory') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Inventory</a></li>
                <li><a href="{{ route('admin.reports.fines') }}" class="nav-submenu-link {{ request()->routeIs('admin.reports.fines') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i> Fines</a></li>
            </ul>

            <!-- <div class="nav-section">Administration</div> -->
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            @endif

            @if(Auth::user()?->hasRole('librarian'))
            <a href="{{ route('librarian.profile') }}" class="nav-link {{ request()->routeIs('librarian.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> <span>My Profile</span>
            </a>
            @elseif(Auth::user()?->hasRole('admin'))
            <a href="{{ route('staff.profile') }}" class="nav-link {{ request()->routeIs('staff.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> <span>My Profile</span>
            </a>
            @endif

            @auth
            <!-- <div class="nav-section">AI Tools</div>
            <a href="{{ route('chatbot.index') }}" class="nav-link {{ request()->routeIs('chatbot.*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots-fill"></i> AI Chatbot
            </a> -->
            @endauth
            @endif

            @auth
            <div class="nav-section" style="margin-top: auto;">Account</div>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('*.profile*') || request()->routeIs('profile.*') ? 'active' : '' }}" style="display: flex; align-items: center; justify-content: space-between; gap: 8px;" title="View & Edit Profile">
                <div style="display: flex; align-items: center; gap: 10px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    @if(Auth::user()?->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Avatar" style="width: 22px; height: 22px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.2);">
                    @else
                        <i class="bi bi-person-circle" style="font-size: 1.05rem;"></i>
                    @endif
                    <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.85rem;">{{ Auth::user()->name }}</span>
                </div>
                <span class="badge" style="font-size: 0.65rem; padding: 2px 7px; background: rgba(99, 102, 241, 0.2); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.4); border-radius: 999px; font-weight: 600;">Edit</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" style="padding: 0 12px 12px; margin-top: 4px;">
                @csrf
                <button type="submit" class="nav-link" style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;">
                    <i class="bi bi-box-arrow-left"></i> Sign Out
                </button>
            </form>
            @endauth
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="top-bar" style="background: transparent; border: none; padding: 24px 32px 10px;">
            <div style="display: flex; align-items: center; gap: 12px; width: 30%;">
                <button class="btn-theme-toggle me-2" onclick="if(window.innerWidth <= 768){ document.getElementById('sidebar').classList.toggle('mobile-open'); } else { document.getElementById('sidebar').classList.toggle('collapsed'); }" title="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h1 style="font-weight: 700; color: #1e293b; font-size: 1.4rem; margin: 0;">{{ $__env->yieldContent('title') ?: $__env->yieldContent('page-title') ?: 'Dashboard' }}</h1>
            </div>
            
            <div style="flex: 1; display: flex; justify-content: center;">
                <form action="{{ route('global.search') }}" method="GET" style="position: relative; width: 100%; max-width: 450px;" id="global-search-form">
                    <input type="text" name="q" id="global-search-input" value="{{ request('q') }}" placeholder="Search books, members, ISBN..." style="width: 100%; padding: 10px 40px 10px 20px; border-radius: 30px; border: none; background: #f1f5f9; color: #1e293b; font-size: 0.9rem; outline: none;" autocomplete="off">
                    <button type="submit" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: none; color: #64748b; cursor: pointer; font-size: 0.95rem;">
                        <i class="bi bi-search"></i>
                    </button>
                    <!-- Floating Autocomplete Container -->
                    <div id="global-search-dropdown" class="shadow-lg bg-white rounded-4 border border-light" style="display: none; position: absolute; top: calc(100% + 8px); left: 0; right: 0; z-index: 1060; max-height: 380px; overflow-y: auto; padding: 6px 0;"></div>
                </form>
            </div>

            <div class="top-actions" style="width: 30%; justify-content: flex-end; gap: 24px;">
                @auth
                @php
                    $unreadNotifications = \Illuminate\Support\Facades\DB::table('notifications')
                        ->where('notifiable_type', 'App\Models\User')
                        ->where('notifiable_id', Auth::id())
                        ->whereNull('read_at')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                    $unreadCount = $unreadNotifications->count();
                @endphp
                <div class="dropdown">
                    <div style="position: relative; cursor: pointer;" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications" id="notificationBellTrigger">
                        <i class="bi bi-bell" style="font-size: 1.2rem; color: #1e293b;"></i>
                        <span id="notificationBadgeDot" style="position: absolute; top: 0px; right: 1px; width: 9px; height: 9px; background-color: #ef4444; border-radius: 50%; border: 2px solid white; display: {{ $unreadCount > 0 ? 'block' : 'none' }};"></span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 330px; border-radius: 14px; font-size: 0.84rem;">
                        <li class="dropdown-header fw-bold text-dark d-flex justify-content-between align-items-center py-1">
                            <div class="d-flex align-items-center gap-2">
                                <span>Notifications</span>
                                <span class="badge bg-primary rounded-pill" id="notificationBadgeCount" style="display: {{ $unreadCount > 0 ? 'inline-block' : 'none' }};">{{ $unreadCount }} New</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 text-danger fw-semibold" id="clearAllNotificationsBtn" title="Clear all notifications" onclick="clearAllNotifications(event)" style="font-size: 0.75rem; display: {{ $unreadCount > 0 ? 'inline-flex' : 'none' }}; align-items: center; gap: 4px;">
                                <i class="bi bi-trash3" style="font-size: 0.8rem;"></i> Clear
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <div id="notificationItemsList">
                            @forelse($unreadNotifications as $n)
                                @php $data = json_decode($n->data, true); @endphp
                                <li class="p-2 border-bottom position-relative notification-item" id="notif-item-{{ $n->id }}" style="transition: all 0.25s ease;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <strong class="d-block text-dark mb-1" style="font-size: 0.85rem;">{{ $data['title'] ?? 'Notification' }}</strong>
                                        <button type="button" class="btn btn-sm btn-link text-muted p-0 text-decoration-none ms-2 clear-single-notif-btn" title="Clear this notification" onclick="clearSingleNotification(event, '{{ $n->id }}')" style="font-size: 1.1rem; line-height: 0.8; opacity: 0.5; transition: 0.2s;" onmouseover="this.style.opacity=1;this.style.color='#ef4444'" onmouseout="this.style.opacity=0.5;this.style.color=''">
                                            &times;
                                        </button>
                                    </div>
                                    <span class="text-secondary d-block small mb-1" style="line-height: 1.3;">{{ $data['message'] ?? '' }}</span>
                                    <small class="text-muted font-monospace" style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</small>
                                </li>
                            @empty
                                <li class="p-3 text-center text-muted small" id="noNotificationsMsg">No new notifications</li>
                            @endforelse
                        </div>
                        <li class="text-center pt-2">
                            @if(Auth::user()->roles->first()?->name === 'student')
                                <a href="{{ route('student.notifications.index') }}" class="small fw-semibold text-primary text-decoration-none">View All Notifications</a>
                            @else
                                <a href="{{ route('circulation.index') }}" class="small fw-semibold text-primary text-decoration-none">View Circulation Console</a>
                            @endif
                        </li>
                    </ul>
                </div>
                
                <div style="display: flex; align-items: center; gap: 12px; border-left: 1px solid #e2e8f0; padding-left: 24px;">
                    <div style="text-align: right; line-height: 1.2;">
                        <div style="font-weight: 600; font-size: 0.85rem; color: #1e293b;">{{ Auth::user()->name }}</div>
                        <div style="font-size: 0.7rem; color: #64748b;">{{ ucfirst(Auth::user()->roles->first()?->name ?? 'User') }}</div>
                    </div>
                    @php
                        $photoUrl = Auth::user()->student?->photo ? Storage::url(Auth::user()->student->photo) : (Auth::user()->photo ? Storage::url(Auth::user()->photo) : null);
                        $initials = collect(explode(' ', Auth::user()->name))->map(function($segment) { return strtoupper(substr($segment, 0, 1)); })->take(2)->join('');
                    @endphp
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #4f46e5;">
                    @else
                        <div style="width: 36px; height: 36px; border-radius: 50%; background-color: #4f46e5; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem;">
                            {{ $initials }}
                        </div>
                    @endif
                </div>
                @endauth
            </div>
        </header>

        <main class="page-content">
            @if ($errors->any())
                <div class="alert-glass error animate-in" style="margin-bottom: 20px;">
                    <i class="bi bi-exclamation-triangle-fill" style="color: var(--danger);"></i>
                    <strong>Please fix the following:</strong>
                    <ul style="margin: 6px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert-glass success animate-in" style="margin-bottom: 20px;">
                    <i class="bi bi-check-circle-fill" style="color: var(--success);"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-glass error animate-in" style="margin-bottom: 20px;">
                    <i class="bi bi-exclamation-triangle-fill" style="color: var(--danger);"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Admin "viewing as" preview banner (per-request only, no real login swap) --}}
            @php $viewingAs = session('viewing_as'); @endphp
            @if($viewingAs)
            <div class="animate-in" style="
                display:flex; align-items:center; gap:14px; flex-wrap:wrap;
                background: linear-gradient(135deg, rgba(245,158,11,0.18), rgba(99,102,241,0.12));
                border:1px solid rgba(245,158,11,0.4);
                border-radius: var(--radius-sm);
                padding:12px 18px; margin-bottom:20px;
                box-shadow: 0 0 0 3px rgba(245,158,11,0.05);">
                <i class="bi bi-person-bounding-box" style="font-size:1.3rem; color: var(--warning);"></i>
                <div style="flex:1; min-width:200px;">
                    <strong style="color: var(--text-primary);">Preview — viewing dashboard as {{ $viewingAs['name'] }}</strong>
                    <span style="color: var(--text-muted); font-size:0.8rem;">
                        ({{ $viewingAs['role'] }}). This is a preview, not a real login — your admin session is unchanged.
                    </span>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn-ghost" style="text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Return to Admin
                </a>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Chatbot FAB (floating action button) -->
    @auth
    <button class="chatbot-fab" onclick="toggleChatbot()" id="chatFab" title="AI Chatbot">
        <i class="bi bi-robot"></i>
    </button>

    <div class="chatbot-panel" id="chatPanel">
        <div class="chatbot-header">
            <i class="bi bi-robot" style="font-size: 1.3rem; color: var(--accent);"></i>
            <div>
                <h5>Library AI Assistant</h5>
                <small style="font-size: 0.7rem; color: var(--text-muted);">English </small>
            </div>
        </div>
        <div class="chatbot-messages" id="chatMessages">
            <div class="chat-msg bot">
                <div class="chat-bubble">Hello! 👋 I'm your Smart Library Assistant. Ask me about books, fines, due dates, or research papers!</div>
            </div>
        </div>
        <div class="chatbot-input">
            <input type="text" id="chatInput" placeholder="Type a message..." onkeydown="if(event.key==='Enter') sendChat()">
            <button onclick="sendChat()"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ensure unified GyanKosh light theme is active
        document.documentElement.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');

        // Sidebar collapsible sub-menus
        document.querySelectorAll('[data-toggle="submenu"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                const chevron = this.querySelector('.nav-toggle-chevron');
                const isChevron = chevron && (e.target === chevron || chevron.contains(e.target));
                const href = this.getAttribute('href');
                if (href === '#' || !href || href.startsWith('javascript:') || isChevron) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('data-target'));
                    if (!target) return;
                    target.classList.toggle('show');
                    if (chevron) chevron.classList.toggle('rotated');
                }
            });
        });

        // Chatbot toggle
        function toggleChatbot() {
            document.getElementById('chatPanel').classList.toggle('open');
        }

        // Send chat message
        function sendChat() {
            const input = document.getElementById('chatInput');
            const msg = input.value.trim();
            if (!msg) return;

            // Show user message
            appendChat('user', msg);
            input.value = '';

            // Show typing indicator
            const typingId = 'typing-' + Date.now();
            appendChat('bot', '...', typingId);

            // Send to server
            fetch('{{ route("chatbot.query") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: msg })
            })
            .then(r => r.json())
            .then(data => {
                removeChat(typingId);
                appendChat('bot', data.reply || 'Sorry, something went wrong.');
            })
            .catch(() => {
                removeChat(typingId);
                appendChat('bot', 'Connection error. Please try again.');
            });
        }

        function appendChat(type, text, id) {
            const container = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = 'chat-msg ' + type;
            if (id) div.id = id;
            div.innerHTML = '<div class="chat-bubble">' + escapeHtml(text) + '</div>';
            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        function removeChat(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        // Global Search Autocomplete Script
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('global-search-input');
            const searchDropdown = document.getElementById('global-search-dropdown');
            let debounceTimer = null;

            if (!searchInput || !searchDropdown) return;

            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(debounceTimer);

                if (query.length < 2) {
                    searchDropdown.style.display = 'none';
                    searchDropdown.innerHTML = '';
                    return;
                }

                debounceTimer = setTimeout(() => {
                    fetch(`{{ route('global.search.suggest') }}?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (!data || data.total === 0) {
                                searchDropdown.innerHTML = `
                                    <div class="px-3 py-2 text-center text-muted small">
                                        No results found for "${escapeHtml(query)}"
                                    </div>
                                `;
                                searchDropdown.style.display = 'block';
                                return;
                            }

                            let html = '';
                            const sections = [
                                { key: 'users', title: 'Members', icon: 'bi-people text-success' },
                                { key: 'books', title: 'Books', icon: 'bi-journal-bookmark text-primary' },
                                { key: 'borrowings', title: 'Loans / Circulation', icon: 'bi-arrow-left-right text-warning' },
                                { key: 'papers', title: 'Research Papers', icon: 'bi-file-earmark-medical text-info' },
                                { key: 'categories', title: 'Categories', icon: 'bi-tags text-secondary' }
                            ];

                            sections.forEach(sec => {
                                if (data[sec.key] && data[sec.key].length > 0) {
                                    html += `
                                        <div class="px-3 py-1 bg-light text-uppercase fw-bold text-muted" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                            <i class="bi ${sec.icon} me-1"></i> ${sec.title}
                                        </div>
                                    `;
                                    data[sec.key].forEach(item => {
                                        html += `
                                            <a href="${item.url}" class="d-flex align-items-center justify-content-between px-3 py-2 text-decoration-none text-dark hover-bg-light" style="font-size: 0.85rem; border-bottom: 1px solid #f8fafc;">
                                                <div class="text-truncate me-2">
                                                    <div class="fw-semibold text-truncate" style="max-width: 320px;">${escapeHtml(item.title)}</div>
                                                    <div class="text-secondary small text-truncate" style="font-size: 0.75rem; max-width: 320px;">${escapeHtml(item.subtitle)}</div>
                                                </div>
                                                <span class="badge ${item.badge_class} rounded-pill" style="font-size: 0.68rem;">${item.badge}</span>
                                            </a>
                                        `;
                                    });
                                }
                            });

                            html += `
                                <div class="p-2 text-center border-top">
                                    <button type="submit" class="btn btn-sm btn-link text-primary text-decoration-none fw-bold small p-0">
                                        View all ${data.total} result(s) <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            `;

                            searchDropdown.innerHTML = html;
                            searchDropdown.style.display = 'block';
                        })
                        .catch(err => console.debug('Search suggestion error:', err));
                }, 250);
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                    searchDropdown.style.display = 'none';
                }
            });

            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2 && searchDropdown.children.length > 0) {
                    searchDropdown.style.display = 'block';
                }
            });
        });

        // Notifications Management (Clear All & Clear Single)
        function clearAllNotifications(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const btn = document.getElementById('clearAllNotificationsBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width:0.7rem;height:0.7rem;"></span> Clearing...';
            }

            fetch('{{ route("notifications.clear") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'clear' })
            })
            .then(res => res.json())
            .then(data => {
                const list = document.getElementById('notificationItemsList');
                if (list) {
                    list.innerHTML = '<li class="p-3 text-center text-muted small" id="noNotificationsMsg">No new notifications</li>';
                }
                const badgeCount = document.getElementById('notificationBadgeCount');
                if (badgeCount) badgeCount.style.display = 'none';
                const badgeDot = document.getElementById('notificationBadgeDot');
                if (badgeDot) badgeDot.style.display = 'none';
                if (btn) btn.style.display = 'none';
            })
            .catch(err => {
                console.error('Error clearing notifications:', err);
                window.location.reload();
            });
        }

        function clearSingleNotification(e, id) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const item = document.getElementById('notif-item-' + id);
            if (item) {
                item.style.opacity = '0.3';
                item.style.pointerEvents = 'none';
            }

            fetch('{{ url("/notifications") }}/' + id + '/clear', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'clear' })
            })
            .then(res => res.json())
            .then(data => {
                if (item) {
                    item.remove();
                }
                const list = document.getElementById('notificationItemsList');
                const remainingItems = list ? list.querySelectorAll('.notification-item') : [];
                const badgeCount = document.getElementById('notificationBadgeCount');
                const badgeDot = document.getElementById('notificationBadgeDot');
                const clearBtn = document.getElementById('clearAllNotificationsBtn');

                if (remainingItems.length === 0) {
                    if (list) {
                        list.innerHTML = '<li class="p-3 text-center text-muted small" id="noNotificationsMsg">No new notifications</li>';
                    }
                    if (badgeCount) badgeCount.style.display = 'none';
                    if (badgeDot) badgeDot.style.display = 'none';
                    if (clearBtn) clearBtn.style.display = 'none';
                } else {
                    if (badgeCount) {
                        badgeCount.textContent = remainingItems.length + ' New';
                    }
                }
            })
            .catch(err => {
                console.error('Error clearing single notification:', err);
                if (item) {
                    item.style.opacity = '1';
                    item.style.pointerEvents = 'auto';
                }
            });
        }
    </script>

    @yield('scripts')
    @yield('extra-js')
    @livewireScripts
    <script type="speculationrules">
    {
        "prefetch": [
            {
                "where": {
                    "and": [
                        { "href_matches": "/*" },
                        { "not": { "href_matches": "/logout*" } },
                        { "not": { "selector_matches": "[data-no-prefetch], [target=_blank]" } }
                    ]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
</body>
</html>
