<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - CLIMAX SPORT</title>
    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (v1.11.3 with bi-flask, bi-beaker, etc.) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-red: #0f172a;
            --primary-red-hover: #1e293b;
            --primary-dark: #0f172a;
            --sidebar-bg: #f8fafc;
            --sidebar-hover: #f1f5f9;
            --sidebar-border: #edf2f7;
            --bg-body: #ffffff;
        }

        /* Direct SVG Mask for bi-flask to ensure 100% instant display across all browsers and caches */
        .bi-flask, i.bi-flask {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1;
            vertical-align: -0.125em;
            background-color: currentColor;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M4.5 0a.5.5 0 0 0 0 1H5v5.36L.503 13.717A1.5 1.5 0 0 0 1.783 16h12.434a1.5 1.5 0 0 0 1.28-2.282L11 6.359V1h.5a.5.5 0 0 0 0-1zM10 2H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1.22l.61 1H10a.5.5 0 1 0 0 1h1.442l.611 1H11a.5.5 0 1 0 0 1h1.664l.611 1H12a.5.5 0 1 0 0 1h1.886l.758 1.24a.5.5 0 0 1-.427.76H1.783a.5.5 0 0 1-.427-.76l4.57-7.48A.5.5 0 0 0 6 6.5V1h4z'/%3E%3C/svg%3E") no-repeat center / contain;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M4.5 0a.5.5 0 0 0 0 1H5v5.36L.503 13.717A1.5 1.5 0 0 0 1.783 16h12.434a1.5 1.5 0 0 0 1.28-2.282L11 6.359V1h.5a.5.5 0 0 0 0-1zM10 2H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1.22l.61 1H10a.5.5 0 1 0 0 1h1.442l.611 1H11a.5.5 0 1 0 0 1h1.664l.611 1H12a.5.5 0 1 0 0 1h1.886l.758 1.24a.5.5 0 0 1-.427.76H1.783a.5.5 0 0 1-.427-.76l4.57-7.48A.5.5 0 0 0 6 6.5V1h4z'/%3E%3C/svg%3E") no-repeat center / contain;
        }
        .bi-flask::before, i.bi-flask::before {
            content: "" !important;
            display: none !important;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: #334155;
            min-height: 100vh;
        }

        .font-jakarta {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }

        /* Sidebar Styling (Clean Light Theme dengan Background Sangat Halus agar Tombol Putih Pop) */
        .sidebar {
            width: 340px;
            background-color: var(--sidebar-bg);
            color: #475569;
            min-height: 100vh;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            transition: transform 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            border-right: 1px solid var(--sidebar-border);
            box-shadow: 2px 0 16px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
        }

        /* Modern slim scrollbar that never squeezes the links */
        .sidebar-scroll {
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(203, 213, 225, 0.5) transparent;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-button {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent !important;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(203, 213, 225, 0.6);
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.9);
        }

        .sidebar-brand {
            padding: 1.4rem 1.6rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 14px;
            background-color: var(--sidebar-bg);
            border-bottom: 1px solid var(--sidebar-border);
        }

        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            background: #0f172a;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
        }

        .sidebar-brand-text {
            color: #0f172a;
            font-weight: 800;
            font-size: 1.22rem;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .sidebar-brand-text span {
            color: #64748b;
        }

        .sidebar-brand-sub {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .sidebar-section-title {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 1.35rem 1.6rem 0.45rem;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 1.25rem;
            margin: 0;
        }

        .sidebar-nav .nav-item {
            margin-bottom: 5px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0.76rem 1.25rem;
            color: #475569;
            font-weight: 600;
            font-size: 0.92rem;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.18rem;
            color: #64748b;
            transition: color 0.2s ease;
        }

        .sidebar-nav .nav-link:hover {
            color: #0f172a;
            background-color: #f8fafc;
            border-color: transparent;
        }

        .sidebar-nav .nav-link:hover i {
            color: #0f172a;
        }

        /* Active Menu Item (Latar Putih Elevated Card dengan Warna Teks & Ikon Normal Sesuai Permintaan) */
        .sidebar-nav .nav-link.active {
            color: #475569 !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.1), 0 2px 4px rgba(15, 23, 42, 0.05) !important;
        }

        .sidebar-nav .nav-link.active i {
            color: #64748b !important;
        }

        .sidebar-nav .nav-link.active .arrow-chevron {
            color: #64748b !important;
        }

        /* Chevron Arrow Animation (SS 1 Panah Bawah) */
        .sidebar-nav .nav-link .arrow-chevron {
            font-size: 0.75rem;
            transition: transform 0.25s ease;
            margin-left: auto;
        }

        .sidebar-nav .nav-link[aria-expanded="true"] .arrow-chevron {
            transform: rotate(180deg);
        }

        /* Submenu Container (Muncul di Bawahnya Tanpa Garis Vertikal) */
        .sidebar-submenu {
            list-style: none;
            padding-left: 0.5rem;
            margin: 4px 0 6px 0.75rem;
            border-left: none;
        }

        .sidebar-submenu .nav-link {
            padding: 0.6rem 1.1rem;
            font-size: 0.88rem;
            color: #475569;
            border-radius: 10px;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .sidebar-submenu .nav-link:hover {
            color: #0f172a;
            background-color: #f1f5f9;
        }

        .sidebar-submenu .nav-link.active-sub {
            color: #475569 !important;
            background-color: #ffffff !important;
            border: 1px solid #edf2f7 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            font-weight: 600;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            margin-left: 340px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8fafc;
            transition: margin-left 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Sidebar Closed State (Desktop) */
        html.sidebar-closed body .sidebar,
        body.sidebar-closed .sidebar {
            transform: translateX(-100%);
        }

        html.sidebar-closed body .main-wrapper,
        body.sidebar-closed .main-wrapper {
            margin-left: 0;
        }

        /* Mobile Drawer State */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 6px 0 24px rgba(0, 0, 0, 0.15);
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
            body.sidebar-open-mobile .sidebar {
                transform: translateX(0);
            }
        }

        /* Backdrop overlay for mobile drawer */
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        body.sidebar-open-mobile .sidebar-backdrop {
            opacity: 1;
            visibility: visible;
        }

        /* Sidebar Toggle Button Styling */
        #sidebarToggle {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: #64748b;
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            outline: none;
        }

        #sidebarToggle:hover {
            background-color: #f1f5f9;
            color: #0f172a;
            border-color: #e2e8f0;
        }

        #sidebarToggle:active {
            transform: scale(0.94);
            background-color: #e2e8f0;
        }

        /* Top Header Navbar */
        .topbar {
            height: 68px;
            background-color: #ffffff;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #edf2f7;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #1e293b;
            font-weight: 600;
            padding: 4px 12px 4px 4px;
            border-radius: 30px;
            background-color: #ffffff;
            border: 1px solid #edf2f7;
            transition: all 0.2s;
        }

        .user-dropdown .dropdown-toggle:hover {
            background-color: #f8fafc;
        }

        .avatar-box {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #0f172a;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Content Area */
        .content-area {
            padding: 1.75rem;
            flex-grow: 1;
        }

        /* Cards & Buttons (Clean White Look) */
        .card {
            border: 1px solid #edf2f7;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            background-color: #ffffff;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            font-size: 1.05rem;
            color: #0f172a;
        }

        .btn-primary-red {
            background-color: var(--primary-red);
            color: white;
            border: none;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-primary-red:hover {
            background-color: #b9040f;
            color: white;
            box-shadow: 0 4px 12px rgba(227, 6, 19, 0.3);
        }

        /* Status Badges */
        .badge-pending { background-color: #f59e0b; color: white; }
        .badge-success { background-color: #10b981; color: white; }
        .badge-danger { background-color: #ef4444; color: white; }
        .badge-info { background-color: #06b6d4; color: white; }

        /* ========================================================
           LUXURY ADMIN PAGINATION (CLEAN, MODERN, NO BLUE)
        ======================================================== */
        .pagination-wrapper-card {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 16px;
            padding: 14px 22px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .card-footer .pagination-wrapper-card {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569; /* Slate, NO BOOTSTRAP BLUE! */
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .pagination .page-link:hover {
            color: var(--primary-red, #e30613);
            background-color: #f8fafc;
            border-color: #cbd5e1;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .pagination .page-item.active .page-link {
            color: #ffffff !important;
            background-color: var(--primary-red, #e30613) !important;
            border-color: var(--primary-red, #e30613) !important;
            box-shadow: 0 4px 14px rgba(227, 6, 19, 0.35) !important;
            font-weight: 700;
            transform: translateY(-1px);
        }

        .pagination .page-item.disabled .page-link {
            color: #cbd5e1 !important;
            background-color: #f8fafc !important;
            border-color: #f1f5f9 !important;
            cursor: not-allowed;
            opacity: 0.75;
            box-shadow: none !important;
            transform: none !important;
        }

        .pagination .page-link:focus {
            box-shadow: 0 0 0 3px rgba(227, 6, 19, 0.15);
            outline: none;
        }

        /* ========================================================= */
        /* TOP-CENTER FLOATING TOAST / NOTIFICATION PILL             */
        /* ========================================================= */
        .admin-toast-container {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100000;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            pointer-events: none;
        }
        .admin-toast {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 22px;
            border-radius: 9999px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            box-shadow: 0 10px 28px -4px rgba(15, 23, 42, 0.3), 0 4px 10px -2px rgba(15, 23, 42, 0.15);
            white-space: nowrap;
            max-width: 90vw;
            opacity: 0;
            transform: translateY(-24px) scale(0.95);
            transition: opacity 0.32s cubic-bezier(0.16, 1, 0.3, 1), transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .admin-toast.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .admin-toast.hide {
            opacity: 0;
            transform: translateY(-20px) scale(0.94);
        }
        .admin-toast-success {
            background: #0f172a;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .admin-toast-success .admin-toast-icon {
            color: #34d399;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
        }
        .admin-toast-error {
            background: #0f172a;
            color: #ffffff;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }
        .admin-toast-error .admin-toast-icon {
            color: #f87171;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
        }
        .admin-toast-text {
            color: #f8fafc;
        }
    </style>

    <!-- Immediate Sidebar State Restoration (Anti-Flicker) -->
    <script>
        (function() {
            try {
                if (window.innerWidth >= 992 && localStorage.getItem('climaks_sidebar_closed') === 'true') {
                    document.documentElement.classList.add('sidebar-closed');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Sidebar (Clean Light White Theme) -->
    <aside class="sidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('images/climax-logo-dark.png') }}" alt="CLIMAX SPORT" style="height: 30px; width: auto; object-fit: contain;">
            </a>
            <button type="button" class="btn btn-sm btn-light border d-lg-none" id="sidebarMobileClose" title="Tutup Menu">
                <i class="bi bi-x-lg text-secondary"></i>
            </button>
        </div>

        <div class="flex-grow-1 sidebar-scroll py-3">
            @php $adminRole = auth()->check() ? auth()->user()->admin_role : 'superadmin'; @endphp
            <ul class="sidebar-nav">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Dropdown Menu Kategori Kendaraan -->
                @if(in_array($adminRole, ['superadmin', 'showroom']))
                @php
                    $isKendaraanActive = request()->routeIs('admin.kategori-kendaraan.*') || request()->routeIs('admin.kendaraan.*') || request()->routeIs('admin.brand.*');
                @endphp
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ $isKendaraanActive ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#collapseKategoriKendaraan" 
                       role="button" 
                       aria-expanded="{{ $isKendaraanActive ? 'true' : 'false' }}" 
                       aria-controls="collapseKategoriKendaraan">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori Kendaraan</span>
                        </span>
                        <i class="bi bi-chevron-down arrow-chevron"></i>
                    </a>

                    <!-- Submenu Kategori Kendaraan -->
                    <div class="collapse {{ $isKendaraanActive ? 'show' : '' }}" id="collapseKategoriKendaraan">
                        <ul class="sidebar-submenu">
                            <li class="nav-item">
                                <a href="{{ route('admin.kendaraan.index') }}" 
                                   class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kendaraan.*') && !request()->filled('brand') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-grid-3x3-gap-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Semua Mobil</span>
                                    </span>
                                </a>
                            </li>

                            <!-- Submenu Brand Supercar dengan Logo Resmi -->
                            @php
                                $sidebarBrands = [
                                    'Mercedes-Benz' => ['logo' => 'mercedes-benz.svg', 'name' => 'Mercedes-Benz'],
                                    'Porsche'       => ['logo' => 'porsche.svg',       'name' => 'Porsche'],
                                    'Ferrari'       => ['logo' => 'ferrari.svg',       'name' => 'Ferrari'],
                                    'Lamborghini'   => ['logo' => 'lamborghini.svg',   'name' => 'Lamborghini'],
                                    'McLaren'       => ['logo' => 'mclaren-icon.svg',  'name' => 'McLaren'],
                                    'BMW'           => ['logo' => 'bmw.svg',           'name' => 'BMW'],
                                ];
                            @endphp
                            @foreach($sidebarBrands as $sBrand => $sData)
                                <li class="nav-item">
                                    <a href="{{ route('admin.kendaraan.index', ['brand' => $sBrand]) }}" 
                                       class="nav-link d-flex align-items-center {{ request('brand') === $sBrand ? 'active-sub' : '' }}">
                                        <span class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/brands/' . $sData['logo']) }}" 
                                                 alt="{{ $sBrand }}" 
                                                 style="width: 18px; height: 18px; object-fit: contain; filter: drop-shadow(0 1px 1px rgba(0,0,0,0.12));">
                                            <span>{{ $sBrand }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                @endif
                <!-- Dropdown Menu Kategori Sparepart (Sama Seperti Kategori Kendaraan) -->
                @if(in_array($adminRole, ['superadmin', 'suku_cadang']))
                @php
                    $isSparepartActive = request()->routeIs('admin.kategori-sparepart.*') || request()->routeIs('admin.sparepart.*');
                    $sidebarSparepartKategori = \App\Models\KategoriSparepart::all();
                @endphp
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ $isSparepartActive ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#collapseKategoriSparepart" 
                       role="button" 
                       aria-expanded="{{ $isSparepartActive ? 'true' : 'false' }}" 
                       aria-controls="collapseKategoriSparepart">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-box-seam-fill"></i>
                            <span>Kategori Sparepart</span>
                        </span>
                        <i class="bi bi-chevron-down arrow-chevron"></i>
                    </a>

                    <!-- Submenu Kategori Sparepart -->
                    <div class="collapse {{ $isSparepartActive ? 'show' : '' }}" id="collapseKategoriSparepart">
                        <ul class="sidebar-submenu">
                            <li class="nav-item">
                                <a href="{{ route('admin.sparepart.index') }}" 
                                   class="nav-link d-flex align-items-center {{ request()->routeIs('admin.sparepart.*') && !request()->filled('category') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-grid-3x3-gap-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Semua Sparepart</span>
                                    </span>
                                </a>
                            </li>

                            @foreach($sidebarSparepartKategori as $spKat)
                                @php
                                    $katNameLower = strtolower($spKat->name);
                                    if ($katNameLower === 'ban' || str_contains($katNameLower, 'ban')) {
                                        $spIcon = 'bi-circle';
                                    } elseif (str_contains($katNameLower, 'oli') || str_contains($katNameLower, 'pelumas') || str_contains($katNameLower, 'fluida')) {
                                        $spIcon = 'bi-droplet-half';
                                    } elseif (str_contains($katNameLower, 'shock') || str_contains($katNameLower, 'peredam') || str_contains($katNameLower, 'suspensi')) {
                                        $spIcon = 'bi-sliders2-vertical';
                                    } elseif (str_contains($katNameLower, 'rem') || str_contains($katNameLower, 'brake')) {
                                        $spIcon = 'bi-disc';
                                    } elseif (str_contains($katNameLower, 'aki') || str_contains($katNameLower, 'listrik') || str_contains($katNameLower, 'battery')) {
                                        $spIcon = 'bi-battery-charging';
                                    } elseif (str_contains($katNameLower, 'chemical') || str_contains($katNameLower, 'additive') || str_contains($katNameLower, 'cleaner')) {
                                        $spIcon = 'bi-flask';
                                    } elseif (str_contains($katNameLower, 'ac') || str_contains($katNameLower, 'kabin') || str_contains($katNameLower, 'radiator') || str_contains($katNameLower, 'pendingin') || str_contains($katNameLower, 'coolant')) {
                                        $spIcon = 'bi-wind';
                                    } elseif (str_contains($katNameLower, 'detail') || str_contains($katNameLower, 'proteksi') || str_contains($katNameLower, 'care') || str_contains($katNameLower, 'bodi') || str_contains($katNameLower, 'body')) {
                                        $spIcon = 'bi-shield-check';
                                    } elseif (str_contains($katNameLower, 'fast') || str_contains($katNameLower, 'consumable') || str_contains($katNameLower, 'rutin')) {
                                        $spIcon = 'bi-arrow-repeat';
                                    } elseif (str_contains($katNameLower, 'filter') || str_contains($katNameLower, 'filtrasi')) {
                                        $spIcon = 'bi-funnel';
                                    } else {
                                        $spIcon = 'bi-box-seam';
                                    }
                                @endphp
                                <li class="nav-item">
                                    <a href="{{ route('admin.sparepart.index', ['category' => $spKat->id]) }}" 
                                       class="nav-link d-flex align-items-center {{ request('category') == $spKat->id ? 'active-sub' : '' }}">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="bi {{ $spIcon }} text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                            <span>{{ $spKat->name }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                @endif
                <!-- Dropdown Menu Layanan & Operasional (Dinamis per Role RBAC — disembunyikan untuk Owner) -->
                @if(in_array($adminRole, ['superadmin', 'showroom', 'suku_cadang', 'administrasi']))
                @php
                    $canSeeService = in_array($adminRole, ['owner', 'superadmin', 'suku_cadang']);
                    $canSeeSales = in_array($adminRole, ['owner', 'superadmin', 'administrasi']);
                    $canSeeTestDrive = in_array($adminRole, ['owner', 'superadmin', 'showroom']);

                    $isLayananActive = ($canSeeService && (request()->routeIs('admin.jenis-service.*') || request()->routeIs('admin.booking-service.*')))
                        || ($canSeeSales && request()->routeIs('admin.sales.*'))
                        || ($canSeeTestDrive && request()->routeIs('admin.test-drive.*'));

                    $pendingTestDriveCount = 0;
                    $pendingBookingServiceCount = 0;
                    try {
                        if ($canSeeTestDrive && \Illuminate\Support\Facades\Schema::hasTable('reservasi_test_drives')) {
                            $pendingTestDriveCount = \App\Models\ReservasiTestDrive::whereIn('status', ['pending', 'menunggu', 'menunggu konfirmasi', 'Pending', 'Menunggu', 'Menunggu Konfirmasi'])->count();
                        }
                        if ($canSeeService && \Illuminate\Support\Facades\Schema::hasTable('booking_services')) {
                            $pendingBookingServiceCount = \App\Models\BookingService::whereIn('status', ['pending', 'menunggu', 'menunggu konfirmasi', 'Pending', 'Menunggu', 'Menunggu Konfirmasi'])->count();
                        }
                    } catch (\Throwable $e) {
                        $pendingTestDriveCount = 0;
                        $pendingBookingServiceCount = 0;
                    }
                    $totalPendingLayananCount = $pendingTestDriveCount + $pendingBookingServiceCount;
                @endphp
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ $isLayananActive ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#collapseLayananOperasional" 
                       role="button" 
                       aria-expanded="{{ $isLayananActive ? 'true' : 'false' }}" 
                       aria-controls="collapseLayananOperasional">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-tools"></i>
                            <span>Layanan & Operasional</span>
                        </span>
                        <span class="d-flex align-items-center gap-1.5">
                            @if($totalPendingLayananCount > 0)
                                <span class="badge rounded-pill bg-danger text-white font-monospace" style="font-size: 0.65rem; padding: 0.25em 0.55em;" title="{{ $pendingBookingServiceCount }} Booking Service &amp; {{ $pendingTestDriveCount }} VIP Test Drive menunggu">
                                    {{ $totalPendingLayananCount }}
                                </span>
                            @endif
                            <i class="bi bi-chevron-down arrow-chevron ms-0"></i>
                        </span>
                    </a>

                    <!-- Submenu Layanan & Operasional -->
                    <div class="collapse {{ $isLayananActive ? 'show' : '' }}" id="collapseLayananOperasional">
                        <ul class="sidebar-submenu">
                            @if($canSeeService)
                            <li class="nav-item">
                                <a href="{{ route('admin.jenis-service.index') }}" 
                                   class="nav-link d-flex align-items-center {{ request()->routeIs('admin.jenis-service.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-wrench-adjustable-circle-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Jenis Service</span>
                                    </span>
                                </a>
                            </li>
                            @endif
                            @if($canSeeSales)
                            <li class="nav-item">
                                <a href="{{ route('admin.sales.index') }}" 
                                   class="nav-link d-flex align-items-center {{ request()->routeIs('admin.sales.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-badge-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Tim Sales</span>
                                    </span>
                                </a>
                            </li>
                            @endif
                            @if($canSeeService)
                            <li class="nav-item">
                                <a href="{{ route('admin.booking-service.index') }}" 
                                   class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.booking-service.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-tools text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Booking Service</span>
                                    </span>
                                    @if($pendingBookingServiceCount > 0)
                                        <span class="badge rounded-pill bg-danger text-white font-monospace" style="font-size: 0.68rem; padding: 0.25em 0.55em;">
                                            {{ $pendingBookingServiceCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            @endif
                            @if($canSeeTestDrive)
                            <li class="nav-item">
                                <a href="{{ route('admin.test-drive.index') }}" 
                                   class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.test-drive.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-calendar2-check-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>VIP Test Drive</span>
                                    </span>
                                    @if($pendingTestDriveCount > 0)
                                        <span class="badge rounded-pill bg-danger text-white font-monospace" style="font-size: 0.68rem; padding: 0.25em 0.55em;">
                                            {{ $pendingTestDriveCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>

                <!-- Dropdown Menu Transaksi & User (List seperti Kategori Kendaraan) -->
                @endif
                <!-- Menu Khusus Owner: Laporan Transaksi (Tampil di Bawah Grafik Dashboard) -->
                @if($adminRole === 'owner')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard', ['laporan' => 1]) }}" class="nav-link {{ (request()->routeIs('admin.dashboard') && request()->boolean('laporan')) ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan Transaksi</span>
                    </a>
                </li>
                @endif

                @if(in_array($adminRole, ['superadmin', 'administrasi']))
                @php
                    $isTransaksiActive = request()->routeIs('admin.transaksi.*') || request()->routeIs('admin.customer.*');
                    $pendingTransaksiCount = 0;
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('transaksis')) {
                            $pendingTransaksiCount = \App\Models\Transaksi::whereIn('status', [
                                'Menunggu Verifikasi Admin', 'Menunggu Verifikasi', 'Pending', 'pending', 'menunggu', 'menunggu verifikasi', 'menunggu verifikasi admin'
                            ])->count();
                        }
                    } catch (\Throwable $e) {
                        $pendingTransaksiCount = 0;
                    }
                @endphp
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ $isTransaksiActive ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#collapseTransaksiUser" 
                       role="button" 
                       aria-expanded="{{ $isTransaksiActive ? 'true' : 'false' }}" 
                       aria-controls="collapseTransaksiUser">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Transaksi & User</span>
                        </span>
                        <span class="d-flex align-items-center gap-1.5">
                            @if($pendingTransaksiCount > 0)
                                <span class="badge rounded-pill bg-danger text-white font-monospace" style="font-size: 0.65rem; padding: 0.25em 0.55em;" title="{{ $pendingTransaksiCount }} transaksi menunggu verifikasi">
                                    {{ $pendingTransaksiCount }}
                                </span>
                            @endif
                            <i class="bi bi-chevron-down arrow-chevron ms-0"></i>
                        </span>
                    </a>

                    <!-- Submenu Transaksi & User -->
                    <div class="collapse {{ $isTransaksiActive ? 'show' : '' }}" id="collapseTransaksiUser">
                        <ul class="sidebar-submenu">
                            <li class="nav-item">
                                <a href="{{ route('admin.transaksi.index') }}" 
                                   class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.transaksi.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-receipt text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Data Transaksi</span>
                                    </span>
                                    @if($pendingTransaksiCount > 0)
                                        <span class="badge rounded-pill bg-danger text-white font-monospace" style="font-size: 0.68rem; padding: 0.25em 0.55em;">
                                            {{ $pendingTransaksiCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.customer.index') }}" 
                                   class="nav-link d-flex align-items-center {{ request()->routeIs('admin.customer.*') ? 'active-sub' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-people-fill text-dark" style="font-size: 0.95rem; width: 18px; text-align: center;"></i>
                                        <span>Data Customer</span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
            </ul>
        </div>

        <!-- Sidebar Bottom Footer (Kelola Admin — Khusus Owner & Superadmin) -->
        @if(in_array($adminRole, ['owner', 'superadmin']))
        <div class="sidebar-footer p-3 border-top mt-auto" style="background-color: var(--sidebar-bg); border-color: var(--sidebar-border) !important;">
            <a href="{{ route('admin.kelola-admin.index') }}" class="d-flex align-items-center gap-2 text-decoration-none {{ request()->routeIs('admin.kelola-admin.*') ? 'text-danger' : 'text-dark' }} fw-bold" style="font-size: 0.85rem;">
                <i class="bi bi-shield-lock-fill fs-5 {{ request()->routeIs('admin.kelola-admin.*') ? 'text-danger' : 'text-secondary' }}"></i>
                <span>Kelola Admin</span>
            </a>
        </div>
        @endif
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        @if($adminRole === 'owner' && !request()->routeIs('admin.kelola-admin.*'))
            <style>
                .main-wrapper form button[type="submit"],
                .main-wrapper a[href*="/create"],
                .main-wrapper a[href*="/edit"],
                .main-wrapper button[data-bs-target^="#edit"],
                .main-wrapper button[data-bs-target^="#add"] {
                    display: none !important;
                }
            </style>
        @endif
        <!-- Top Navbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-link text-secondary p-0 border-0 fs-5" id="sidebarToggle" title="Toggle Sidebar">
                    <i class="bi bi-layout-sidebar"></i>
                </button>
                @if(trim($__env->yieldContent('title')))
                    <h1 class="topbar-title mb-0">@yield('title')</h1>
                @endif
            </div>

            @php
                $txPendingStatuses = ['Menunggu Verifikasi Admin', 'Menunggu Verifikasi', 'Pending', 'pending', 'menunggu', 'menunggu verifikasi', 'menunggu verifikasi admin'];
                $opPendingStatuses = ['Pending', 'Menunggu', 'Menunggu Konfirmasi', 'pending', 'menunggu', 'menunggu konfirmasi'];

                $radarAllowTx = in_array($adminRole, ['owner', 'superadmin', 'administrasi']);
                $radarAllowTd = in_array($adminRole, ['owner', 'superadmin', 'showroom']);
                $radarAllowBk = in_array($adminRole, ['owner', 'superadmin', 'suku_cadang']);

                $radarTxCount = $radarAllowTx ? ($pendingTransaksiCount ?? 0) : 0;
                $radarTdCount = $radarAllowTd ? ($pendingTestDriveCount ?? 0) : 0;
                $radarBkCount = $radarAllowBk ? ($pendingBookingServiceCount ?? 0) : 0;
                $adminPendingQueue = collect();

                try {
                    if ($radarAllowTx && \Illuminate\Support\Facades\Schema::hasTable('transaksis')) {
                        if (!isset($pendingTransaksiCount)) {
                            $radarTxCount = \App\Models\Transaksi::whereIn('status', $txPendingStatuses)->count();
                        }
                        $pendingTxs = \App\Models\Transaksi::with(['customer', 'kendaraan', 'bookingService.jenisService'])
                            ->whereIn('status', $txPendingStatuses)
                            ->latest()
                            ->take(10)
                            ->get();

                        foreach ($pendingTxs as $ptx) {
                            $ptxCar = $ptx->isCarTransaction() ? ($ptx->kendaraan ?: $ptx->resolveKendaraan()) : null;
                            if ($ptx->isCarTransaction()) {
                                $summary = ($ptxCar ? \App\Models\Transaksi::formatVehicleName($ptxCar) : 'Unit Supercar')
                                    . ' • ' . $ptx->purchase_scheme_label
                                    . ' (Rp ' . number_format($ptx->total_amount ?? 0, 0, ',', '.') . ')';
                            } else {
                                $summary = \Illuminate\Support\Str::limit((string) ($ptx->notes ?: ('Invoice #' . $ptx->invoice_number)), 55);
                            }
                            $adminPendingQueue->push((object) [
                                'badge'      => 'Transaksi',
                                'badgeClass' => 'bg-danger text-white',
                                'customer'   => $ptx->customer->name ?? 'Guest',
                                'summary'    => $summary,
                                'url'        => route('admin.transaksi.show', $ptx->id),
                                'created_at' => $ptx->created_at,
                            ]);
                        }
                    }

                    if ($radarAllowTd && \Illuminate\Support\Facades\Schema::hasTable('reservasi_test_drives')) {
                        if (!isset($pendingTestDriveCount)) {
                            $radarTdCount = \App\Models\ReservasiTestDrive::whereIn('status', $opPendingStatuses)->count();
                        }
                        $pendingTds = \App\Models\ReservasiTestDrive::with(['customer', 'kendaraan'])
                            ->whereIn('status', $opPendingStatuses)
                            ->latest()
                            ->take(10)
                            ->get();

                        foreach ($pendingTds as $ptd) {
                            $locLower = strtolower((string) ($ptd->test_drive_location ?? ''));
                            $isVipTd = !empty($ptd->is_vip_priority) || str_contains($locLower, 'private delivery') || str_contains($locLower, 'alamat klien');
                            $carName = $ptd->kendaraan ? \App\Models\Transaksi::formatVehicleName($ptd->kendaraan) : 'Supercar Unit';
                            $dateStr = $ptd->schedule_date ? \Carbon\Carbon::parse($ptd->schedule_date)->format('d M Y') : '-';
                            $adminPendingQueue->push((object) [
                                'badge'      => $isVipTd ? 'Test Drive' : 'Viewing',
                                'badgeClass' => $isVipTd ? 'bg-warning text-dark' : 'bg-dark text-white',
                                'customer'   => $ptd->customer->name ?? 'Customer',
                                'summary'    => "{$carName} • {$dateStr}" . ($ptd->schedule_time ? " ({$ptd->schedule_time})" : ''),
                                'url'        => route('admin.test-drive.index'),
                                'created_at' => $ptd->created_at,
                            ]);
                        }
                    }

                    if ($radarAllowBk && \Illuminate\Support\Facades\Schema::hasTable('booking_services')) {
                        if (!isset($pendingBookingServiceCount)) {
                            $radarBkCount = \App\Models\BookingService::whereIn('status', $opPendingStatuses)->count();
                        }
                        $pendingBks = \App\Models\BookingService::with(['customer', 'kendaraan', 'jenisService'])
                            ->whereIn('status', $opPendingStatuses)
                            ->latest()
                            ->take(10)
                            ->get();

                        foreach ($pendingBks as $pbk) {
                            $pkgName = $pbk->jenisService->name ?? 'Konsultasi / Custom Service';
                            $dateStr = $pbk->schedule_date ? \Carbon\Carbon::parse($pbk->schedule_date)->format('d M Y') : '-';
                            $adminPendingQueue->push((object) [
                                'badge'      => 'Servis',
                                'badgeClass' => 'bg-primary text-white',
                                'customer'   => $pbk->customer->name ?? 'Customer',
                                'summary'    => "{$pkgName} — {$pbk->vehicle_display_name} ({$dateStr})",
                                'url'        => route('admin.booking-service.index'),
                                'created_at' => $pbk->created_at,
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    $adminPendingQueue = collect();
                }

                $adminPendingQueue = $adminPendingQueue->sortByDesc('created_at')->take(12)->values();
                $totalAdminPendingCount = $radarTxCount + $radarTdCount + $radarBkCount;
            @endphp
            <div class="d-flex align-items-center gap-3">
                @if($adminRole !== 'owner')
                <!-- Dropdown Radar Antrean Menunggu Tindakan (Lintas Modul) -->
                <div class="dropdown">
                    <button type="button"
                            class="btn btn-light position-relative rounded-circle d-flex align-items-center justify-content-center border"
                            style="width: 38px; height: 38px; background: #ffffff;"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            title="Antrean Menunggu Tindakan">
                        <i class="bi bi-bell fs-6 text-dark"></i>
                        @if($totalAdminPendingCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger font-monospace" style="font-size: 0.62rem; padding: 0.25em 0.5em;">
                                {{ $totalAdminPendingCount > 99 ? '99+' : $totalAdminPendingCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-0 rounded-4 overflow-hidden" style="width: 370px; max-width: 92vw;">
                        <div class="px-3 py-2.5 bg-dark text-white d-flex align-items-center justify-content-between">
                            <span class="fw-bold small"><i class="bi bi-bell-fill text-warning me-1.5"></i>Antrean Menunggu Tindakan</span>
                            @if($totalAdminPendingCount > 0)
                                <span class="badge bg-danger rounded-pill font-monospace" style="font-size: 0.66rem;">{{ $totalAdminPendingCount }} Pending</span>
                            @else
                                <span class="badge bg-success rounded-pill font-monospace" style="font-size: 0.66rem;">0 Pending</span>
                            @endif
                        </div>
                        <div style="max-height: 360px; overflow-y: auto;">
                            @forelse($adminPendingQueue as $qItem)
                                <a href="{{ $qItem->url }}"
                                   class="dropdown-item px-3 py-2.5 border-bottom text-wrap bg-warning bg-opacity-10"
                                   style="white-space: normal;">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div class="min-w-0">
                                            <div class="fw-bold text-dark small text-truncate">{{ $qItem->customer }}</div>
                                            <div class="text-muted" style="font-size: 0.74rem; line-height: 1.35;">{{ $qItem->summary }}</div>
                                        </div>
                                        <span class="badge flex-shrink-0 {{ $qItem->badgeClass }}" style="font-size: 0.62rem;">
                                            {{ $qItem->badge }}
                                        </span>
                                    </div>
                                    <div class="mt-1 text-end">
                                        <small class="text-muted font-monospace" style="font-size: 0.66rem;">
                                            <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($qItem->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </a>
                            @empty
                                <div class="px-3 py-4 text-center text-muted small">
                                    <i class="bi bi-check-circle-fill text-success fs-4 d-block mb-2"></i>
                                    <div class="fw-semibold text-dark">Semua antrean sudah diproses</div>
                                    <div style="font-size: 0.74rem;">Tidak ada transaksi, test drive/viewing, atau servis yang menunggu tindakan.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                @endif

                <div class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="avatar-box">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 0.7rem;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 rounded-3">
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Top-Center Floating Notification / Toast Container -->
        <div id="adminToastContainer" class="admin-toast-container" aria-live="polite" aria-atomic="true">
            @if(session('success'))
                <div class="admin-toast admin-toast-success" role="alert">
                    <i class="bi bi-check-circle-fill admin-toast-icon"></i>
                    <span class="admin-toast-text">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="admin-toast admin-toast-error" role="alert">
                    <i class="bi bi-exclamation-triangle-fill admin-toast-icon"></i>
                    <span class="admin-toast-text">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- Content Area -->
        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle & State Management -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Synchronize body class with html class on DOM ready
            if (document.documentElement.classList.contains('sidebar-closed')) {
                document.body.classList.add('sidebar-closed');
            }

            const sidebarToggleBtn = document.getElementById('sidebarToggle');
            const sidebarMobileCloseBtn = document.getElementById('sidebarMobileClose');
            const backdrop = document.getElementById('sidebarBackdrop');

            function toggleSidebar() {
                const isMobile = window.innerWidth < 992;
                if (isMobile) {
                    document.body.classList.toggle('sidebar-open-mobile');
                } else {
                    document.body.classList.toggle('sidebar-closed');
                    document.documentElement.classList.toggle('sidebar-closed');
                    const isClosed = document.body.classList.contains('sidebar-closed');
                    try {
                        localStorage.setItem('climaks_sidebar_closed', isClosed ? 'true' : 'false');
                    } catch (e) {}

                    // Dispatch window resize event so Chart.js charts and layout adjust smoothly
                    setTimeout(function() {
                        window.dispatchEvent(new Event('resize'));
                    }, 310);
                }
            }

            if (sidebarToggleBtn) {
                sidebarToggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            }

            if (sidebarMobileCloseBtn) {
                sidebarMobileCloseBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.remove('sidebar-open-mobile');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    document.body.classList.remove('sidebar-open-mobile');
                });
            }

            // Close mobile sidebar on nav link click if not dropdown
            document.querySelectorAll('.sidebar-nav .nav-link:not([data-bs-toggle="collapse"])').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        document.body.classList.remove('sidebar-open-mobile');
                    }
                });
            });

            // Auto-dismiss top-center floating toast
            function initAdminToasts() {
                document.querySelectorAll('.admin-toast:not(.toast-init)').forEach(function(toast) {
                    toast.classList.add('toast-init');
                    setTimeout(function() {
                        toast.classList.add('show');
                    }, 60);

                    setTimeout(function() {
                        toast.classList.remove('show');
                        toast.classList.add('hide');
                        setTimeout(function() {
                            toast.remove();
                        }, 380);
                    }, 2800);
                });
            }

            window.showAdminToast = function(message, type = 'success') {
                const container = document.getElementById('adminToastContainer');
                if (!container) return;
                const toast = document.createElement('div');
                const icon = type === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill';
                toast.className = 'admin-toast admin-toast-' + type;
                toast.setAttribute('role', 'alert');
                toast.innerHTML = '<i class="bi ' + icon + ' admin-toast-icon"></i><span class="admin-toast-text">' + message + '</span>';
                container.appendChild(toast);
                setTimeout(function() {
                    toast.classList.add('show');
                }, 30);
                setTimeout(function() {
                    toast.classList.remove('show');
                    toast.classList.add('hide');
                    setTimeout(function() {
                        toast.remove();
                    }, 380);
                }, 2800);
            };

            initAdminToasts();
        });
    </script>
    @stack('scripts')
</body>
</html>