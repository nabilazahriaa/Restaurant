<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BilaBite food</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #1a5c38;
            --sidebar-hover: #256d45;
            --sidebar-active: #2ecc71;
            --sidebar-text: #c8e6c9;
            --topbar-bg: #ffffff;
            --body-bg: #f0f4f2;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        #sidebar.collapsed {
            width: 70px;
        }

        #sidebar .brand {
            padding: 18px 20px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid var(--sidebar-hover);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        #sidebar .brand .brand-text {
            transition: opacity 0.3s ease;
        }

        #sidebar.collapsed .brand-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        #sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        #sidebar .nav-link:hover {
            color: white;
            background-color: var(--sidebar-hover);
            border-left: 3px solid var(--sidebar-active);
        }

        #sidebar .nav-link.active {
            color: white;
            background-color: var(--sidebar-hover);
            border-left: 3px solid var(--sidebar-active);
            font-weight: 600;
        }

        #sidebar .nav-link i {
            font-size: 18px;
            min-width: 20px;
            text-align: center;
        }

        #sidebar .nav-label {
            transition: opacity 0.3s ease;
        }

        #sidebar.collapsed .nav-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        #sidebar .menu-section {
            padding: 10px 20px 5px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #81c784;
            white-space: nowrap;
            transition: opacity 0.3s ease;
        }

        #sidebar.collapsed .menu-section {
            opacity: 0;
        }

        #sidebar {
            display: flex;
            flex-direction: column; /* ← tambah ini */
        }

        #sidebar .mt-auto {
            margin-top: auto !important;
        }

        /* ── TOPBAR ── */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 60px;
            background-color: var(--topbar-bg);
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            padding: 0 20px;
            z-index: 999;
            transition: left 0.3s ease;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        }

        #topbar.collapsed {
            left: 70px;
        }

        #toggle-btn {
            background: none;
            border: none;
            font-size: 22px;
            color: #555;
            cursor: pointer;
            padding: 0 10px 0 0;
        }

        #toggle-btn:hover {
            color: var(--sidebar-bg);
        }

        /* ── MAIN CONTENT ── */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: 60px;
            padding: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        #main-content.collapsed {
            margin-left: 70px;
        }

        /* ── TOOLTIP saat collapsed ── */
        #sidebar.collapsed .nav-link {
            position: relative;
        }

        #sidebar.collapsed .nav-link:hover::after {
            content: attr(data-title);
            position: absolute;
            left: 70px;
            background: #333;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 13px;
            white-space: nowrap;
            z-index: 9999;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="brand">
        <i class="bi bi-shop text-success fs-4"></i>
        <span class="brand-text">BilaBite</span>
    </div>

    <div class="mt-2">
        <div class="menu-section">Main Menu</div>

        <a href="{{ route('auth.dashboard') }}"
           data-title="Kategori"
           class="nav-link {{ request()->routeIs('auth.*') ? 'active' : '' }}">
            <i class="bi bi-house"></i>
            <span class="nav-label">Dashboard</span>
        </a>

        <a href="{{ route('categories.index') }}"
           data-title="Kategori"
           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span class="nav-label">Kategori</span>
        </a>

        <a href="{{ route('menus.index') }}"
           data-title="Menu"
           class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span class="nav-label">Menu</span>
        </a>

        <a href="{{ route('users.index') }}"
           data-title="User"
           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span class="nav-label">Pengguna</span>
        </a>

        <a href="{{ route('orders.index') }}"
           data-title="Order"
           class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag"></i>
            <span class="nav-label">Pesanan</span>
        </a>
    </div>

    <div class="mt-auto p-3">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- TOPBAR -->
<div id="topbar">
    <button id="toggle-btn" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
    <span class="fw-semibold text-muted">
        🍽️ Selamat Datang di BilaBite! 
    </span>
</div>

<!-- MAIN CONTENT -->
<div id="main-content">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        const sidebar     = document.getElementById('sidebar');
        const topbar      = document.getElementById('topbar');
        const mainContent = document.getElementById('main-content');

        sidebar.classList.toggle('collapsed');
        topbar.classList.toggle('collapsed');
        mainContent.classList.toggle('collapsed');

        // Simpan state di localStorage
        const isCollapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
    }

    // Restore state saat halaman dibuka
    window.onload = function() {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed) {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('topbar').classList.add('collapsed');
            document.getElementById('main-content').classList.add('collapsed');
        }
    }
</script>

</body>
</html>