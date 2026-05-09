<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nyemil Saji') — Sistem Manajemen Restoran</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='18' fill='%238E280C'/%3E%3Ctext x='50' y='68' font-size='55' text-anchor='middle' fill='%23FEF1A5' font-family='sans-serif'%3ENS%3C/text%3E%3C/svg%3E">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        :root {
            --parmesan: #FEF1A5;
            --lime: #A69B02;
            --olive: #746803;
            --olive-dark: #4A4302;
            --salmon: #B64926;
            --maranara: #8E280C;
            --maranara-dark: #6E1E09;
            --maranara-light: #b8341a;
            --sidebar-bg: #1a0a04;
            --sidebar-border: #3a1508;
            --content-bg: #fdf8f2;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--content-bg);
            color: #2d1a0e;
            margin: 0;
            padding: 0;
        }

        .font-mono { font-family: 'Roboto Mono', monospace; }

        /* ====== SIDEBAR ====== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 260px;
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .sidebar-logo .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--parmesan);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .sidebar-logo .brand-sub {
            font-size: 10px;
            color: #a0816a;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .sidebar-logo .brand-icon {
            width: 36px; height: 36px;
            background: var(--maranara);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--parmesan);
            font-size: 16px;
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(142,40,12,0.4);
        }

        .sidebar-user {
            padding: 16px 20px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-user .avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--salmon), var(--maranara));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .sidebar-user .user-info .name {
            font-size: 13px;
            font-weight: 600;
            color: #e8d5c4;
            line-height: 1.2;
        }

        .sidebar-user .user-info .role {
            font-size: 11px;
            color: #a0816a;
            text-transform: capitalize;
        }

        .sidebar-nav { padding: 12px 12px; flex: 1; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b4f3a;
            padding: 12px 8px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #b09080;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(254,241,165,0.08);
            color: var(--parmesan);
        }

        .nav-item.active {
            background: linear-gradient(135deg, var(--maranara), #b8341a);
            color: var(--parmesan);
            box-shadow: 0 4px 12px rgba(142,40,12,0.35);
        }

        .nav-item .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 14px;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--sidebar-border);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            background: rgba(182,73,38,0.15);
            border: 1px solid rgba(182,73,38,0.25);
            color: #e07055;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: rgba(182,73,38,0.25);
            color: #f08870;
        }

        /* ====== TOPBAR ====== */
        .topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 60px;
            background: rgba(253,248,242,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e8d8c8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 90;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--maranara);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .badge-time {
            font-family: 'Roboto Mono', monospace;
            font-size: 12px;
            color: var(--olive);
            background: rgba(166,155,2,0.1);
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(166,155,2,0.25);
        }

        /* ====== MAIN CONTENT ====== */
        .main-content {
            margin-left: 260px;
            margin-top: 60px;
            padding: 28px 28px;
            min-height: calc(100vh - 60px);
        }

        /* ====== CARDS ====== */
        .card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            border: 1px solid #f0e0d0;
            box-shadow: 0 2px 12px rgba(142,40,12,0.06);
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--maranara-dark);
            margin-bottom: 16px;
        }

        /* ====== STAT CARDS ====== */
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px 24px;
            border: 1px solid #f0e0d0;
            box-shadow: 0 2px 12px rgba(142,40,12,0.06);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 80px; height: 80px;
            border-radius: 0 14px 0 80px;
            opacity: 0.08;
        }

        .stat-card.maranara-card::before { background: var(--maranara); }
        .stat-card.salmon-card::before   { background: var(--salmon); }
        .stat-card.olive-card::before    { background: var(--olive); }
        .stat-card.lime-card::before     { background: var(--lime); }

        .stat-card .stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .stat-card.maranara-card .stat-icon { background: rgba(142,40,12,0.1); color: var(--maranara); }
        .stat-card.salmon-card   .stat-icon { background: rgba(182,73,38,0.1); color: var(--salmon); }
        .stat-card.olive-card    .stat-icon { background: rgba(116,104,3,0.1); color: var(--olive); }
        .stat-card.lime-card     .stat-icon { background: rgba(166,155,2,0.1); color: var(--lime); }

        .stat-card .stat-value {
            font-family: 'Roboto Mono', monospace;
            font-size: 26px;
            font-weight: 700;
            color: var(--maranara-dark);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-card .stat-label {
            font-size: 12.5px;
            color: #9a7060;
            font-weight: 500;
        }

        /* ====== BUTTONS ====== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--maranara);
            color: var(--parmesan);
        }

        .btn-primary:hover {
            background: var(--maranara-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(142,40,12,0.35);
        }

        .btn-secondary {
            background: rgba(142,40,12,0.08);
            color: var(--maranara);
            border: 1px solid rgba(142,40,12,0.2);
        }

        .btn-secondary:hover {
            background: rgba(142,40,12,0.15);
        }

        .btn-success {
            background: var(--lime);
            color: white;
        }

        .btn-success:hover { background: var(--olive); }

        .btn-danger {
            background: rgba(220,50,50,0.1);
            color: #dc3232;
            border: 1px solid rgba(220,50,50,0.2);
        }

        .btn-danger:hover { background: rgba(220,50,50,0.18); }

        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* ====== FORM INPUTS ====== */
        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--olive-dark);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1.5px solid #e8d0c0;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            background: white;
            color: var(--olive-dark);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            border-color: var(--maranara);
            box-shadow: 0 0 0 3px rgba(142,40,12,0.12);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23746803' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
        }

        /* ====== TABLES ====== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #9a7060;
            padding: 10px 16px;
            border-bottom: 2px solid #f0e0d0;
            text-align: left;
        }

        .data-table tbody td {
            padding: 12px 16px;
            font-size: 13.5px;
            color: var(--olive-dark);
            border-bottom: 1px solid #f8f0e8;
        }

        .data-table tbody tr:hover { background: #fdf5ed; }

        /* ====== BADGES ====== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .badge-available { background: rgba(166,155,2,0.12); color: var(--olive); border: 1px solid rgba(166,155,2,0.25); }
        .badge-occupied  { background: rgba(142,40,12,0.1); color: var(--maranara); border: 1px solid rgba(142,40,12,0.2); }
        .badge-reserved  { background: rgba(182,73,38,0.1); color: var(--salmon); border: 1px solid rgba(182,73,38,0.2); }
        .badge-pending   { background: rgba(234,179,8,0.12); color: #b45309; border: 1px solid rgba(234,179,8,0.25); }
        .badge-cooking   { background: rgba(182,73,38,0.1); color: var(--salmon); border: 1px solid rgba(182,73,38,0.2); }
        .badge-done      { background: rgba(34,197,94,0.1); color: #15803d; border: 1px solid rgba(34,197,94,0.2); }

        /* ====== PAGE HEADER ====== */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--maranara-dark);
            margin: 0 0 4px;
        }

        .page-header p {
            font-size: 13px;
            color: #9a7060;
            margin: 0;
        }

        /* ====== ALERT ====== */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(34,197,94,0.1);
            color: #15803d;
            border: 1px solid rgba(34,197,94,0.2);
        }

        .alert-danger {
            background: rgba(220,50,50,0.1);
            color: #b91c1c;
            border: 1px solid rgba(220,50,50,0.2);
        }

        /* ====== GRID MEJA ====== */
        .table-card {
            border-radius: 14px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .table-card:hover { transform: translateY(-2px); }

        .table-card.available {
            background: rgba(166,155,2,0.08);
            border-color: rgba(166,155,2,0.3);
        }

        .table-card.occupied {
            background: rgba(142,40,12,0.08);
            border-color: rgba(142,40,12,0.3);
        }

        .table-card.reserved {
            background: rgba(182,73,38,0.08);
            border-color: rgba(182,73,38,0.3);
        }

        .table-card .table-num {
            font-size: 28px;
            font-weight: 800;
            font-family: 'Roboto Mono', monospace;
            line-height: 1;
        }

        .table-card.available .table-num { color: var(--olive); }
        .table-card.occupied  .table-num { color: var(--maranara); }
        .table-card.reserved  .table-num { color: var(--salmon); }

        /* ====== KITCHEN CARD ====== */
        .kitchen-order-card {
            background: white;
            border-radius: 14px;
            border: 2px solid #f0e0d0;
            overflow: hidden;
            transition: all 0.2s;
        }

        .kitchen-order-card:hover { box-shadow: 0 8px 24px rgba(142,40,12,0.12); }

        .kitchen-order-card .card-header {
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kitchen-order-card.pending .card-header  { background: rgba(234,179,8,0.1); border-bottom: 1px solid rgba(234,179,8,0.2); }
        .kitchen-order-card.cooking .card-header  { background: rgba(182,73,38,0.1); border-bottom: 1px solid rgba(182,73,38,0.2); }
        .kitchen-order-card.finished .card-header { background: rgba(34,197,94,0.08); border-bottom: 1px solid rgba(34,197,94,0.15); }

        .progress-bar {
            height: 6px;
            border-radius: 3px;
            background: #f0e0d0;
            overflow: hidden;
        }

        .progress-bar .fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--salmon), var(--maranara));
            transition: width 1s linear;
        }

        /* ====== SCROLLBAR ====== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d0b8a8; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #b09080; }

        /* ====== DIVIDER ====== */
        .divider {
            border: none;
            border-top: 1px solid #f0e0d0;
            margin: 16px 0;
        }
    </style>
</head>
<body>
    @auth
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <div class="brand-icon"><i class="fas fa-utensils"></i></div>
                <div class="brand-name">Nyemil Saji</div>
                <div class="brand-sub">Sistem Manajemen Restoran</div>
            </div>

            <!-- User Info -->
            <div class="sidebar-user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ ucfirst(auth()->user()->role ?? 'Staff') }}</div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                @if(auth()->user()->hasRole('admin'))
                    <div class="nav-section-label">Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-gauge-high"></i></span> Dashboard
                    </a>
                    <a href="{{ route('admin.table.management') }}" class="nav-item {{ request()->routeIs('admin.table.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-chair"></i></span> Manajemen Meja
                    </a>
                    <a href="{{ route('admin.user.management') }}" class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-users"></i></span> Manajemen Pengguna
                    </a>
                    <a href="{{ route('admin.menu.management') }}" class="nav-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-bowl-food"></i></span> Menu & Stok
                    </a>
                    <a href="{{ route('admin.financial.report') }}" class="nav-item {{ request()->routeIs('admin.financial.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-file-invoice-dollar"></i></span> Laporan Keuangan
                    </a>
                    <a href="{{ route('admin.discounts') }}" class="nav-item {{ request()->routeIs('admin.discounts') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-tags"></i></span> Promo & Diskon
                    </a>
                    <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-sliders"></i></span> Pengaturan
                    </a>
                @endif

                @if(auth()->user()->hasRole('kasir'))
                    <div class="nav-section-label">Kasir</div>
                    <a href="{{ route('kasir.table.grid') }}" class="nav-item {{ request()->routeIs('kasir.table.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-table-cells"></i></span> Grid Meja & Antrian
                    </a>
                    <a href="{{ route('kasir.order.create') }}" class="nav-item {{ request()->routeIs('kasir.order.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span> Buat Order
                    </a>
                    <a href="{{ route('kasir.payment.process') }}" class="nav-item {{ request()->routeIs('kasir.payment.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-cash-register"></i></span> Pembayaran
                    </a>
                @endif

                @if(auth()->user()->hasRole('koki'))
                    <div class="nav-section-label">Dapur</div>
                    <a href="{{ route('koki.kitchen') }}" class="nav-item {{ request()->routeIs('koki.kitchen') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-fire-burner"></i></span> Kitchen Display
                    </a>
                @endif
            </nav>

            <!-- Logout -->
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-title">{{ $title ?? 'Nyemil Saji' }}</div>
            <div class="topbar-right">
                <span class="badge-time" id="live-clock"></span>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            @if(session('message'))
                <div class="alert alert-success">
                    <i class="fas fa-circle-check"></i> {{ session('message') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
            {{ $slot ?? '' }}
        </main>

    @else
        <!-- Guest Layout -->
        <main>@yield('content')</main>
    @endauth

    @livewireScripts

    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const el = document.getElementById('live-clock');
            if (el) el.textContent = `${h}:${m}:${s}`;
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
