<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Library') — Knowledge AI Library</title>
    <meta name="description" content="Hybrid AI-Based Recommendation and NLP Chatbot Framework for Smart Academic Libraries">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --accent: #06d6a0;
            --accent-glow: rgba(6, 214, 160, 0.3);
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --info: #3b82f6;

            --bg-body: #0f0f1a;
            --bg-sidebar: #12121f;
            --bg-card: rgba(25, 25, 40, 0.75);
            --bg-card-hover: rgba(35, 35, 55, 0.85);
            --bg-glass: rgba(255, 255, 255, 0.04);
            --bg-input: rgba(255, 255, 255, 0.06);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-glow: rgba(99, 102, 241, 0.4);

            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;

            --sidebar-width: 260px;
            --radius: 16px;
            --radius-sm: 10px;
            --shadow-card: 0 8px 32px rgba(0,0,0,0.4);
            --shadow-glow: 0 0 20px rgba(99, 102, 241, 0.15);
        }

        [data-theme="light"] {
            --bg-body: #f0f2f5;
            --bg-sidebar: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.9);
            --bg-card-hover: rgba(245, 245, 255, 1);
            --bg-glass: rgba(255, 255, 255, 0.7);
            --bg-input: rgba(0, 0, 0, 0.04);
            --border-subtle: rgba(0, 0, 0, 0.08);
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --shadow-card: 0 4px 16px rgba(0,0,0,0.08);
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

        .nav-link:hover, .nav-link.active {
            background: var(--bg-glass);
            color: var(--text-primary);
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(6,214,160,0.08));
            color: var(--primary-light);
            box-shadow: var(--shadow-glow);
        }

        .nav-link i { font-size: 1.1rem; width: 22px; text-align: center; }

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
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            backdrop-filter: blur(16px);
            box-shadow: var(--shadow-card);
            transition: all 0.3s ease;
        }

        .glass-card:hover { background: var(--bg-card-hover); transform: translateY(-2px); }
        .glass-card .card-body { padding: 24px; }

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
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2><i class="bi bi-book-half"></i> Knowledge AI</h2>
            <small>Smart Academic Library</small>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
             <div class="nav-section">Users Management</div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users 
            </a>

            <div class="nav-section">Library</div>
            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext"></i> Book Catalog
            </a>
            <a href="{{ route('circulation.index') }}" class="nav-link {{ request()->routeIs('circulation.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Circulation
            </a>

            <div class="nav-section">Research</div>
            <a href="{{ route('research.index') }}" class="nav-link {{ request()->routeIs('research.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Research Papers
            </a>

            <div class="nav-section">AI Tools</div>
            <a href="{{ route('chatbot.index') }}" class="nav-link {{ request()->routeIs('chatbot.*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots-fill"></i> AI Chatbot
            </a>

            @auth
            <div class="nav-section" style="margin-top: auto;">Account</div>
            <div style="padding: 12px 14px; font-size: 0.82rem; color: var(--text-muted);">
                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="padding: 0 12px 12px;">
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
        <header class="top-bar">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button class="btn-theme-toggle d-md-none" onclick="document.getElementById('sidebar').classList.toggle('mobile-open')">
                    <i class="bi bi-list"></i>
                </button>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="top-actions">
                <button class="btn-theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>
            </div>
        </header>

        <main class="page-content">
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
                <small style="font-size: 0.7rem; color: var(--text-muted);">English & नेपाली supported</small>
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
        // Theme toggle
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            document.getElementById('themeIcon').className = next === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        }

        // Restore theme
        const saved = localStorage.getItem('theme');
        if (saved) {
            document.documentElement.setAttribute('data-theme', saved);
            if (saved === 'light') document.getElementById('themeIcon').className = 'bi bi-sun-fill';
        }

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
    </script>

    @yield('scripts')
</body>
</html>
