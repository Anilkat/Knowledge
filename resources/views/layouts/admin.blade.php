<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - KyanKosh</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        :root {
            --primary: #667eea;
            --dark-bg: #0f1419;
            --card-bg: rgba(30, 35, 46, 0.8);
            --glass: rgba(255, 255, 255, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1f2e 100%);
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            overflow-y: auto;
            padding-top: 20px;
            z-index: 1000;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        .sidebar-logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-logo h5 {
            color: var(--primary);
            margin: 0;
        }

        .sidebar-menu {
            list-style: none;
        }

        .menu-item {
            position: relative;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #a0a0a0;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .menu-link:hover {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .menu-link.active {
            background: rgba(102, 126, 234, 0.15);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .menu-link i {
            width: 24px;
            margin-right: 12px;
        }

        .submenu {
            display: none;
            background: rgba(255, 255, 255, 0.02);
            list-style: none;
        }

        .submenu.show {
            display: block;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            padding: 10px 20px 10px 60px;
            color: #8a8a8a;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-size: 0.95rem;
        }

        .submenu-link:hover {
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .submenu-link.active {
            color: var(--primary);
            border-left-color: var(--primary);
        }

        /* Main Content */
        .admin-main {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: var(--glass);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-header h1 {
            margin: 0;
            font-size: 28px;
            background: linear-gradient(135deg, var(--primary), #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-menu a {
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .user-menu a:hover {
            color: #a78bfa;
        }

        /* Cards & Content */
        .content-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .content-card:hover {
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.1);
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary);
            margin: 10px 0;
        }

        .stat-label {
            font-size: 14px;
            color: #a0a0a0;
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #e0e0e0;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Table Styles */
        .datatable-wrapper {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        .datatable-wrapper table {
            color: #e0e0e0;
        }

        .datatable-wrapper th {
            background: rgba(102, 126, 234, 0.15);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px;
            font-weight: 600;
        }

        .datatable-wrapper td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .datatable-wrapper tbody tr:hover {
            background: rgba(102, 126, 234, 0.08);
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .badge-warning {
            background: rgba(234, 179, 8, 0.2);
            color: #eab308;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        .badge-info {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }

        /* Alerts */
        .alert {
            background: var(--glass);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: #e0e0e0;
            border-radius: 8px;
        }

        .alert-success {
            border-color: rgba(34, 197, 94, 0.3);
            background: rgba(34, 197, 94, 0.1);
        }

        .alert-danger {
            border-color: rgba(239, 68, 68, 0.3);
            background: rgba(239, 68, 68, 0.1);
        }

        /* Modal */
        .modal-content {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-title {
            color: var(--primary);
        }

        .btn-close {
            filter: invert(1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .admin-main {
                margin-left: 0;
                padding: 20px;
            }

            .admin-header {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>

    @yield('extra-css')
</head>
<body>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-logo">
            <h5><i class="bi bi-book"></i> Knowledge</h5>
            <small>Admin Panel</small>
        </div>

        <ul class="sidebar-menu">
            <!-- Dashboard -->
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> Dashboard
                </a>
            </li>

            <!-- User Management -->
            <li class="menu-item">
                <a href="{{ route('admin.users.index') }}" class="menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#users-menu">
                    <i class="bi bi-people"></i> Users
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 12px;"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="users-menu">
                    <li><a href="{{ route('admin.users.index') }}" class="submenu-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"><i class="bi bi-person-check"></i> All Users</a></li>
                    <li><a href="{{ route('admin.users.pending') }}" class="submenu-link {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}"><i class="bi bi-hourglass"></i> Pending Approvals</a></li>
                </ul>
            </li>

            <!-- Book Management -->
            <li class="menu-item">
                <a href="{{ route('books.index') }}" class="menu-link" data-toggle="submenu" data-target="#books-menu">
                    <i class="bi bi-book-half"></i> Books
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 12px;"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('books.*', 'admin.categories.*') ? 'show' : '' }}" id="books-menu">
                    <li><a href="{{ route('books.index') }}" class="submenu-link {{ request()->routeIs('books.index') ? 'active' : '' }}"><i class="bi bi-list"></i> All Books</a></li>
                    <li><a href="{{ route('books.create') }}" class="submenu-link {{ request()->routeIs('books.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Add Book</a></li>
                    <li><a href="{{ route('admin.categories.index') }}" class="submenu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a></li>
                </ul>
            </li>

            <!-- Circulation -->
            <li class="menu-item">
                <a href="{{ route('circulation.index') }}" class="menu-link {{ request()->routeIs('circulation.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Circulation
                </a>
            </li>

            <!-- Reports -->
            <li class="menu-item">
                <a href="{{ route('admin.reports.issues') }}" class="menu-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-toggle="submenu" data-target="#reports-menu">
                    <i class="bi bi-bar-chart"></i> Reports
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 12px;"></i>
                </a>
                <ul class="submenu {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reports-menu">
                    <li><a href="{{ route('admin.reports.issues') }}" class="submenu-link {{ request()->routeIs('admin.reports.issues') ? 'active' : '' }}"><i class="bi bi-file-text"></i> Issue Report</a></li>
                    <li><a href="{{ route('admin.reports.overdue') }}" class="submenu-link {{ request()->routeIs('admin.reports.overdue') ? 'active' : '' }}"><i class="bi bi-exclamation-circle"></i> Overdue Report</a></li>
                    <li><a href="{{ route('admin.reports.popular') }}" class="submenu-link {{ request()->routeIs('admin.reports.popular') ? 'active' : '' }}"><i class="bi bi-star"></i> Popular Books</a></li>
                    <li><a href="{{ route('admin.reports.members') }}" class="submenu-link {{ request()->routeIs('admin.reports.members') ? 'active' : '' }}"><i class="bi bi-activity"></i> Member Activity</a></li>
                    <li><a href="{{ route('admin.reports.inventory') }}" class="submenu-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}"><i class="bi bi-box"></i> Inventory</a></li>
                    <li><a href="{{ route('admin.reports.fines') }}" class="submenu-link {{ request()->routeIs('admin.reports.fines') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i> Fines</a></li>
                </ul>
            </li>

            <!-- Settings -->
            <li class="menu-item">
                <a href="{{ route('admin.settings.index') }}" class="menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>

            <!-- Project Reports -->
            <li class="menu-item">
                <a href="{{ route('project.index') }}" class="menu-link {{ request()->routeIs('project.*', 'projects.*', 'research.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Project Reports
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Header -->
        <div class="admin-header">
            <h1>@yield('page-title')</h1>
            <div class="user-menu">
                <span><i class="bi bi-bell"></i></span>
                <a href="{{ route('dashboard') }}" title="Profile"><i class="bi bi-person-circle"></i></a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-link text-decoration-none" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Messages -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Sidebar menu toggle
        document.querySelectorAll('[data-toggle="submenu"]').forEach(link => {
            link.addEventListener('click', function (e) {
                const chevron = this.querySelector('.bi-chevron-down');
                const isChevron = chevron && (e.target === chevron || chevron.contains(e.target));
                const href = this.getAttribute('href');
                if (href === '#' || !href || href.startsWith('javascript:') || isChevron) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('data-target'));
                    if (target) target.classList.toggle('show');
                }
            });
        });

        // Active menu item highlighting
        document.querySelectorAll('.menu-link, .submenu-link').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });
    </script>

    @yield('extra-js')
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
