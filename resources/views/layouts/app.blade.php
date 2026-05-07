<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Sales') — AutoDesk</title>

    {{-- Bootstrap 5 (offline) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        /* ============================================================
           AutoDesk — Dark Automotive Theme
           ============================================================ */
        :root {
            --sidebar-bg: #f4f4f7;
            /* خاکستری بسیار روشن */
            --sidebar-width: 260px;
            --topbar-height: 62px;
            --accent: #d97706;
            /* کمی تیره تر برای خوانایی بهتر در پس زمینه روشن */
            --accent-hover: #b45309;
            --body-bg: #ffffff;
            /* سفید خالص */
            --card-bg: #fcfcfd;
            /* سفید متمایل به خاکستری */
            --card-border: #e5e7eb;
            /* مرزهای کمرنگ */
            --text-primary: #111827;
            /* زغالی تیره */
            --text-secondary: #4b5563;
            /* خاکستری تیره */
            --text-muted: #9ca3af;
            /* خاکستری ملایم */
            --success: #059669;
            --danger: #dc2626;
            --warning: #d97706;
            --info: #2563eb;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            font-size: 0.9rem;
            background: var(--body-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ---- Sidebar ---- */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid #1e2130;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 22px;
            border-bottom: 1px solid #1e2130;
            text-decoration: none;
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 800;
            color: #0d0f14;
            flex-shrink: 0;
        }

        .sidebar-logo-text {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: 0.5px;
        }

        .sidebar-logo-text span {
            color: var(--accent);
        }

        /* Navigation */
        .sidebar-section-label {
            padding: 18px 22px 6px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 22px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 0;
            transition: all 0.18s ease;
            position: relative;
            font-size: 0.875rem;
        }

        .nav-link-item:hover {
            background: rgba(245, 158, 11, 0.07);
            color: var(--text-primary);
        }

        .nav-link-item.active {
            background: rgba(245, 158, 11, 0.12);
            color: var(--accent);
        }

        .nav-link-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--accent);
            border-radius: 0 2px 2px 0;
        }

        .nav-icon {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        /* ---- Main content ---- */
        #main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top bar */
        #topbar {
            height: var(--topbar-height);
            background: var(--sidebar-bg);
            border-bottom: 1px solid #1e2130;
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-title {
            flex: 1;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .topbar-badge {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-secondary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
        }

        /* Content area */
        #content {
            flex: 1;
            padding: 28px;
        }

        /* ---- Cards ---- */
        .card-dark {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 12px;
        }

        .card-dark .card-header {
            background: transparent;
            border-bottom: 1px solid var(--card-border);
            padding: 16px 20px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card-dark .card-body {
            padding: 20px;
        }

        /* ---- Stat cards ---- */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .stat-icon.yellow {
            background: rgba(245, 158, 11, 0.15);
            color: var(--accent);
        }

        .stat-icon.green {
            background: rgba(34, 197, 94, 0.15);
            color: var(--success);
        }

        .stat-icon.red {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
        }

        .stat-icon.blue {
            background: rgba(59, 130, 246, 0.15);
            color: var(--info);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.78rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* ---- Tables ---- */
        .table-dark-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-dark-custom th {
            background: #f8fafc;
            color: var(--text-secondary);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 11px 14px;
            border-bottom: 1px solid var(--card-border);
        }

        .table-dark-custom td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-primary);
            vertical-align: middle;
        }

        .table-dark-custom tr:last-child td {
            border-bottom: none;
        }

        .table-dark-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* ---- Badges ---- */
        .badge-available {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-sold {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-pending {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ---- Forms ---- */
        .form-control,
        .form-select {
            background: var(--card-bg) !important;
            border: 1px solid #2a2e3e !important;
            color: var(--text-primary) !important;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
        }

        .form-control::placeholder {
            color: var(--text-muted) !important;
        }

        .form-label {
            color: var(--text-secondary);
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .invalid-feedback {
            font-size: 0.78rem;
        }

        /* ---- Buttons ---- */
        .btn-accent {
            background: var(--accent);
            border: none;
            color: #0d0f14;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .btn-accent:hover {
            background: var(--accent-hover);
            color: #0d0f14;
        }

        .btn-outline-ghost {
            background: transparent;
            border: 1px solid var(--card-border);
            color: var(--text-secondary);
            padding: 7px 14px;
            border-radius: 8px;
            transition: all 0.15s;
            font-size: 0.82rem;
        }

        .btn-outline-ghost:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-danger-ghost {
            background: transparent;
            border: 1px solid transparent;
            color: var(--danger);
            padding: 4px 10px;
            border-radius: 6px;
            transition: all 0.15s;
            font-size: 0.82rem;
        }

        .btn-danger-ghost:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* ---- Page header ---- */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .page-header .breadcrumb {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin: 0;
        }

        .page-header .breadcrumb a {
            color: var(--accent);
            text-decoration: none;
        }

        /* ---- Alerts ---- */
        .alert-success-dark {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.875rem;
        }

        .alert-danger-dark {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.875rem;
        }

        /* ---- Pagination ---- */
        .pagination .page-link {
            background: var(--card-bg);
            border-color: var(--card-border);
            color: var(--text-secondary);
            font-size: 0.82rem;
        }

        .pagination .page-link:hover {
            background: #22263a;
            color: var(--accent);
        }

        .pagination .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: #0d0f14;
            font-weight: 600;
        }

        .pagination .page-item.disabled .page-link {
            background: #14171f;
            color: var(--text-muted);
        }

        /* Footer */
        #footer {
            background: var(--sidebar-bg);
            border-top: 1px solid #1e2130;
            padding: 14px 28px;
            color: var(--text-muted);
            font-size: 0.78rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            #sidebar.open {
                transform: translateX(0);
            }

            #main {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- ========== SIDEBAR ========== --}}
    <nav id="sidebar">
        <a class="sidebar-logo" href="{{ route('dashboard') }}">
            <div class="sidebar-logo-icon">A</div>
            <div class="sidebar-logo-text">Auto<span>Desk</span></div>
        </a>

        <div class="sidebar-section-label">Main</div>

        <a href="{{ route('dashboard') }}"
            class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">&#9676;</span> Dashboard
        </a>

        <div class="sidebar-section-label">Inventory</div>

        <a href="{{ route('cars.index') }}"
            class="nav-link-item {{ request()->routeIs('cars.*') ? 'active' : '' }}">
            <span class="nav-icon">&#9632;</span> Cars
        </a>

        <a href="{{ route('customers.index') }}"
            class="nav-link-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <span class="nav-icon">&#9650;</span> Customers
        </a>

        <div class="sidebar-section-label">Transactions</div>

        <a href="{{ route('purchases.index') }}"
            class="nav-link-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <span class="nav-icon">&#9660;</span> Purchases
        </a>

        <a href="{{ route('sales.index') }}"
            class="nav-link-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <span class="nav-icon">&#9670;</span> Sales
        </a>

        <div class="sidebar-section-label">Reports</div>

        <a href="{{ route('reports.profits') }}"
            class="nav-link-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <span class="nav-icon">&#9654;</span> Profit Report
        </a>

        <div style="flex:1"></div>

        <div style="padding: 16px 22px; font-size:0.75rem; color: var(--text-muted); border-top: 1px solid #1e2130;">
            Car Sales Management<br>v1.0.0
        </div>
    </nav>

    {{-- ========== MAIN ========== --}}
    <div id="main">
        {{-- Top bar --}}
        <div id="topbar">
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-badge">{{ now()->format('D, d M Y') }}</div>
        </div>

        {{-- Content --}}
        <div id="content">
            {{-- Flash messages --}}
            @if(session('success'))
            <div class="alert-success-dark mb-4">
                &#10003; &nbsp;{{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-danger-dark mb-4">
                &#10007; &nbsp;{{ session('error') }}
            </div>
            @endif

            @yield('content')
        </div>

        {{-- Footer --}}
        <div id="footer">
            <span>AutoDesk &copy; {{ date('Y') }}</span>
            <span>Car Sales Management System</span>
        </div>
    </div>

    {{-- Bootstrap JS (offline) --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')
</body>

</html>