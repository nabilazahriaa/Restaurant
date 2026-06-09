<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viel Restaurant</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green-dark: #1a5c38;
            --green-mid: #256d45;
            --green-light: #2ecc71;
            --body-bg: #f0f4f2;
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--body-bg);
            font-family: 'Segoe UI', sans-serif;
            padding-bottom: 80px;
            padding-top: 65px;
            margin: 0;
        }

        /**top bar */
        #topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 60px;
            background: var(--green-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        #topbar .brand {
            color: white;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        #topbar .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--green-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            color: white;
            cursor: pointer;
        }

        /** main content */
        #main-content {
            max-width: 960px;
            margin: 0 auto;
            padding: 20px 16px;
        }

        /** bottom navbar */
        #bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: 65px;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
        }
        
        #bottom-nav .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            text-decoration: none;
            color: #999;
            font-size: 11px;
            padding: 6px 20px;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        #bottom-nav .nav-item i {
            font-size: 22px;
        }

        #bottom-nav .nav-item:hover,
        #bottom-nav .nav-item:active  {
            color: var(--green-dark);
            background: #e8f5e9;
        }

        /** alert */
        .alert {
            border-radius: 12px;
            border: none;
        }

        /** offcanvas profil */
        .offcanvas-bottom {
            border-radius: 20px 20px 0 0;
            height: auto !important;
        }

        </style>

        @yield('styles')
</head>
<body>
    <!-- Top bar -->
    <div id="topbar">
        <a href="{{ route('menus.index') }}" class="brand">
            <i class="bi bi-shop"></i>
            Viel restoran
        </a>
        <div class="avatar" data-bs-toggle="offcanvas" data-bs-target="#profileoffcanvas">
            {{ strtoupper(substr(Auth::user()->name, 0, 1 )) }}
        </div>
    </div>

    <!-- main-content-->
    <div id="main-content">
        @if(session('success')) 
            <div class="alert alert-success alert-dismissable fade show mb-4">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="button-close" data-bs-dissmiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dissmissable fade show mb-4">
                <i class="bi bi-x-circle me-2"></i> {{ session('error') }}
                <button type="button" class="button-close" data-bs-dissmiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dissmissable fade show mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <!--bottom navbar-->
    <div id="bottom-nav">

        <!-- beranda -->
        <a href="{{ route('auth.dashboard') }}"
            class="nav-item {{ request()->is('/') || request()->routeIs('menus.index') ? 'active' : '' }}">
            <i class="bi bi-house{{ request()->routeIs('menus.index') ? '-fill' : '' }}"></i>
            <span>Beranda</span>
        </a>

        <!-- Menu -->
        <a href="{{ route('menus.index') }}"
            class="nav-item {{ request()->is('menus.create') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>Menu</span>
        </a>

        <!-- Pesanan -->
        <a href="{{ route('pesanan.saya') }}"
            class="nav-item {{ request()->is('orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag{{ request()->routeIs('orders.*') ? '-fill' : '' }}"></i>
            <span>Pesanan</span>
        </a>

        <!-- Profil -->
        <a href="{{ route('profile.index') }}" class="nav-item" data-bs-toggle="offcanvas" data-bs-target="#profileoffcanvas">
            <i class="bi bi-person-circle"></i>
            <span>Profile</span>
        </a>
    </div>

    <!-- Profile off canvas -->
    <div class="offcanvas offcanvas-bottom" tabindex="1" id="profileOffcanvas">
        <div class="offcanvas-body p-4">

            <!-- info user -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width: 55px; height: 55px; background: var(--green-dark)">
                    <span class="text-white fw-bold fs-4">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1))}}
                    </span>
                </div>
                <div>
                    <div class="fw-bold fs-6">{{ Auth::user()->name }}</div>
                    <div class="text-muted small">{{ Auth::user()-> email }}</div>
                    <span class="badge rounded-pill px-3 mt-1"
                          style="background: #e3f2fd; color: #1565c0;">
                        <i class="bi bi-person me-1"></i>    
                    </span>
                </div>
            </div>

            <hr>

            <!-- logout -->
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit"
                        class="btn w-100 py-2 rounded-pill fw-semibold"
                        style="background: #fce4e4; color: #e74c3c;">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </button>
            </form>
           
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>

