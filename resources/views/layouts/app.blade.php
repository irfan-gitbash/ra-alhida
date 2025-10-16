<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RA AL-HIDA')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            /* Light mode colors only */
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --text-primary: #333333;
            --text-secondary: #666666;
            --text-muted: #999999;
            --border-color: #e9ecef;
            --card-bg: #ffffff;
            --shadow: rgba(0, 0, 0, 0.1);
            --gradient-start: #667eea;
            --gradient-end: #764ba2;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--text-primary) !important;
        }

        .sidebar {
            min-height: 100vh;
            background: #ffffff;
            color: #333;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            border-right: 1px solid #e9ecef;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 32px;
            font-weight: bold;
            overflow: hidden;
        }

        .user-avatar .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 12px;
            color: #666;
            background: #e9ecef;
            padding: 4px 12px;
            border-radius: 12px;
            display: inline-block;
        }

        .sidebar .nav-link {
            color: #666;
            padding: 15px 25px;
            border-radius: 0;
            margin: 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 15px;
            font-size: 16px;
        }

        .sidebar .nav-link:hover {
            background-color: #f8f9fa;
            color: #333;
            border-left: 4px solid #667eea;
            padding-left: 21px;
        }

        .sidebar .nav-link.active {
            background-color: #667eea;
            color: white;
            border-left: 4px solid #5a67d8;
        }

        .sidebar .dropdown-menu {
            background: #f8f9fa;
            border: none;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
            position: static !important;
            transform: none !important;
            width: 100%;
            margin: 0;
            border-radius: 0;
            display: none;
        }

        .sidebar .dropdown-menu.show {
            display: block;
        }

        .sidebar .dropdown-item {
            color: #666;
            padding: 10px 45px;
            border-bottom: 1px solid #e9ecef;
            display: block;
            width: 100%;
            text-decoration: none;
        }

        .sidebar .dropdown-item:hover {
            background-color: #e9ecef;
            color: #333;
        }

        .sidebar .dropdown-item:last-child {
            border-bottom: none;
        }

        /* Dropdown animation */
        .sidebar .dropdown-menu {
            transition: all 0.3s ease;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
        }

        .sidebar .dropdown-menu.show {
            opacity: 1;
            max-height: 300px;
        }

        /* Dropdown toggle cursor */
        .sidebar .dropdown-toggle {
            cursor: pointer;
        }

        /* Ensure dropdown items are clickable */
        .sidebar .dropdown-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar .dropdown-item:last-child {
            border-bottom: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                height: 100vh;
                z-index: 1050;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar-header {
                padding: 20px 15px;
            }

            .user-avatar {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }

            .user-avatar .avatar-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }
        }

        /* Smooth transitions */
        .sidebar .nav-link {
            transition: all 0.2s ease-in-out;
        }

        .sidebar .nav-link span {
            font-weight: 500;
        }

        /* Active menu styling */
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-left: 4px solid #5a67d8;
        }

        .sidebar .nav-link.active i {
            color: white;
        }

        /* Dropdown arrow styling */
        .sidebar .dropdown-toggle::after {
            margin-left: auto;
            transition: transform 0.2s ease;
        }

        .sidebar .dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }

        .main-content {
            background-color: var(--bg-secondary);
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px var(--shadow);
            background-color: var(--card-bg);
        }

        .card-header {
            background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }

        .stats-card {
            background: white;
            color: var(--text-primary);
            border-radius: 15px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form Styles */
        .form-control {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .form-control:focus {
            background-color: var(--card-bg);
            border-color: #0d6efd;
            color: var(--text-primary);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .form-label {
            color: var(--text-primary);
        }

        .card-body {
            color: var(--text-primary);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        /* Login Page Specific Styles */
        .vh-100 {
            background-color: var(--bg-primary);
        }

        .alert {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .invalid-feedback {
            color: #dc3545;
        }

        /* Utility Classes for Responsive Design */
        .mobile-only {
            display: none;
        }

        .desktop-only {
            display: block;
        }

        @media (max-width: 768px) {
            .mobile-only {
                display: block;
            }

            .desktop-only {
                display: none;
            }

            .mobile-flex {
                display: flex !important;
            }

            .mobile-hidden {
                display: none !important;
            }

            .mobile-full-width {
                width: 100% !important;
            }

            .mobile-text-center {
                text-align: center !important;
            }

            .mobile-mb-3 {
                margin-bottom: 1rem !important;
            }

            .mobile-p-2 {
                padding: 0.5rem !important;
            }

            .mobile-p-3 {
                padding: 1rem !important;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Focus styles for accessibility */
        .sidebar .nav-link:focus,
        .mobile-toggle:focus,
        .btn:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* Loading state */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Skeleton loading for better UX */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        /* Improved scrollbar for webkit browsers */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Safe area insets for devices with notches */
        @supports (padding: max(0px)) {
            .mobile-header {
                padding-left: max(20px, env(safe-area-inset-left));
                padding-right: max(20px, env(safe-area-inset-right));
                padding-top: max(15px, env(safe-area-inset-top));
            }

            .sidebar {
                padding-top: env(safe-area-inset-top);
            }

            .main-content {
                padding-left: max(15px, env(safe-area-inset-left));
                padding-right: max(15px, env(safe-area-inset-right));
                padding-bottom: max(15px, env(safe-area-inset-bottom));
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .sidebar-backdrop,
            .dropdown-menu,
            .nav-link {
                transition: none !important;
            }
        }

        /* Mobile Sidebar Styles */
        .user-info-mobile {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: 1px solid #e9ecef;
        }

        .user-avatar-mobile {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid rgba(255, 255, 255, 0.3);
            position: relative;
            flex-shrink: 0;
        }

        .avatar-img-mobile {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-placeholder-mobile {
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            color: white;
        }

        .user-details-mobile {
            flex: 1;
            min-width: 0;
        }

        .user-name-mobile {
            font-size: 16px;
            color: white !important;
            margin-bottom: 4px;
            font-weight: 600;
            line-height: 1.2;
            word-wrap: break-word;
        }

        .user-role-mobile {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.9) !important;
            background: rgba(255, 255, 255, 0.15);
            padding: 3px 10px;
            border-radius: 12px;
            display: inline-block;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .mobile-nav-menu {
            padding: 0;
        }

        .mobile-nav-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
            position: relative;
        }

        .mobile-nav-item:hover {
            background-color: #f8f9fa;
            color: #667eea;
            text-decoration: none;
        }

        .mobile-nav-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-left: 4px solid #5a67d8;
        }

        .mobile-nav-item.active:hover {
            color: white;
        }

        .mobile-nav-item i {
            width: 20px;
            margin-right: 15px;
            font-size: 16px;
            text-align: center;
        }

        .mobile-nav-item span {
            flex: 1;
            font-weight: 500;
        }

        .mobile-nav-item.dropdown-toggle::after {
            content: none;
        }

        .mobile-nav-item .fa-chevron-down {
            font-size: 12px;
            transition: transform 0.2s ease;
        }

        .mobile-nav-item[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }

        .mobile-nav-submenu {
            background-color: #f8f9fa;
            border-left: 3px solid #667eea;
        }

        .mobile-nav-subitem {
            display: flex;
            align-items: center;
            padding: 12px 20px 12px 45px;
            color: #666;
            text-decoration: none;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.2s ease;
            font-size: 14px;
        }

        .mobile-nav-subitem:hover {
            background-color: #e9ecef;
            color: #333;
            text-decoration: none;
        }

        .mobile-nav-subitem.active {
            background-color: #667eea;
            color: white;
        }

        .mobile-nav-subitem i {
            width: 16px;
            margin-right: 12px;
            font-size: 14px;
            text-align: center;
        }

        .mobile-nav-divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 10px 0;
        }

        .mobile-nav-item.text-danger:hover {
            background-color: #f8d7da;
            color: #dc3545 !important;
        }

        /* Offcanvas customization */
        .offcanvas-start {
            border-right: 1px solid #e9ecef;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .offcanvas-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 2px solid #667eea;
        }

        .offcanvas-title {
            color: #333 !important;
        }

        /* Mobile responsive adjustments */
        @media (max-width: 576px) {
            .offcanvas-start {
                width: 100% !important;
            }

            .user-avatar-mobile {
                width: 45px;
                height: 45px;
            }

            .user-name-mobile {
                font-size: 14px;
            }

            .mobile-nav-item span {
                font-size: 14px;
            }

            .mobile-nav-subitem span {
                font-size: 12px;
            }
        }

        /* Landscape Mobile */
        @media (max-height: 500px) and (orientation: landscape) {
            .user-info-mobile {
                padding: 10px 15px !important;
            }

            .user-avatar-mobile {
                width: 40px;
                height: 40px;
            }

            .mobile-nav-item {
                padding: 10px 15px;
            }

            .mobile-nav-subitem {
                padding: 8px 15px 8px 35px;
            }
        }

        /* Smooth scrolling for mobile sidebar */
        .offcanvas-body {
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Better touch targets */
        .mobile-nav-item,
        .mobile-nav-subitem {
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        /* Loading state for mobile sidebar */
        .mobile-sidebar-loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100px;
            color: #666;
        }

        /* Accessibility improvements */
        .mobile-nav-item:focus,
        .mobile-nav-subitem:focus {
            outline: 2px solid #667eea;
            outline-offset: -2px;
        }

        /* Mobile header styling */
        .mobile-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Auto-expand dropdowns for active items */
        .mobile-nav-dropdown .mobile-nav-subitem.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        /* Ensure proper spacing */
        @media (max-width: 768px) {
            .main-content {
                padding-top: 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @auth
    <!-- Mobile Header with Hamburger Menu -->
    <div class="d-block d-md-none mb-3 p-3 bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                <i class="fas fa-bars"></i> Menu
            </button>
            <h6 class="mb-0 fw-bold text-primary">RA AL-HIDA</h6>
        </div>
    </div>

    <!-- Mobile Sidebar (Offcanvas) -->
    <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: 300px;">
        <div class="offcanvas-header border-bottom bg-light">
            <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">
                <i class="fas fa-school me-2 text-primary"></i>
                RA AL-HIDA
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <!-- User Info Section -->
        <div class="offcanvas-body p-0">
            <div class="user-info-mobile p-3">
                <div class="d-flex align-items-center">
                    <div class="user-avatar-mobile me-3">
                        @if(Auth::user()->avatar_url)
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-img-mobile">
                        @else
                            <div class="avatar-placeholder-mobile">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="user-details-mobile">
                        <div class="user-name-mobile fw-bold">{{ Auth::user()->name }}</div>
                        <div class="user-role-mobile">{{ Auth::user()->role->display_name ?? 'User' }}</div>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="mobile-nav-menu">
                @if(Auth::user()->role->name == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Master Data -->
                    <div class="mobile-nav-dropdown">
                        <a href="#" class="mobile-nav-item dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#masterDataMobile" aria-expanded="false">
                            <i class="fas fa-database"></i>
                            <span>Master Data</span>
                            <i class="fas fa-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="masterDataMobile">
                            <div class="mobile-nav-submenu">
                                <a href="{{ route('admin.mata-pelajaran.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.mata-pelajaran.*') ? 'active' : '' }}">
                                    <i class="fas fa-book"></i>
                                    <span>Mata Pelajaran</span>
                                </a>
                                <a href="{{ route('admin.kelas.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i>
                                    <span>Kelas</span>
                                </a>
                                <a href="{{ route('admin.tahun-akademik.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.tahun-akademik.*') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-check"></i>
                                    <span>Tahun Akademik</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.guru.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Data Guru</span>
                    </a>

                    <a href="{{ route('admin.siswa.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i>
                        <span>Data Siswa</span>
                    </a>

                    <!-- Pembelajaran -->
                    <div class="mobile-nav-dropdown">
                        <a href="#" class="mobile-nav-item dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#pembelajaranMobile" aria-expanded="false">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Pembelajaran</span>
                            <i class="fas fa-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="pembelajaranMobile">
                            <div class="mobile-nav-submenu">
                                <a href="{{ route('admin.waktu-mengajar.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.waktu-mengajar.*') ? 'active' : '' }}">
                                    <i class="fas fa-clock"></i>
                                    <span>Waktu Mengajar</span>
                                </a>
                                <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.jadwal-pelajaran.*') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-week"></i>
                                    <span>Jadwal Pelajaran</span>
                                </a>
                                <a href="{{ route('admin.materi.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.materi.*') ? 'active' : '' }}">
                                    <i class="fas fa-book-open"></i>
                                    <span>Materi</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.pembayaran.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i>
                        <span>Pembayaran</span>
                    </a>

                    <a href="{{ route('admin.penggajian.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.penggajian.*') ? 'active' : '' }}">
                        <i class="fas fa-wallet"></i>
                        <span>Penggajian</span>
                    </a>

                    <!-- Penilaian -->
                    <div class="mobile-nav-dropdown">
                        <a href="#" class="mobile-nav-item dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#penilaianMobile" aria-expanded="false">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Penilaian</span>
                            <i class="fas fa-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="penilaianMobile">
                            <div class="mobile-nav-submenu">
                                <a href="{{ route('admin.kategori-nilai.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.kategori-nilai.*') ? 'active' : '' }}">
                                    <i class="fas fa-tags"></i>
                                    <span>Kategori Nilai</span>
                                </a>
                                <a href="{{ route('admin.penilaian.index') }}" class="mobile-nav-subitem {{ request()->routeIs('admin.penilaian.*') ? 'active' : '' }}">
                                    <i class="fas fa-clipboard-list"></i>
                                    <span>Penilaian</span>
                                </a>
                            </div>
                        </div>
                    </div>

                @elseif(Auth::user()->role->name == 'guru')
                    <a href="{{ route('guru.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Jadwal Mengajar</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Input Nilai</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-file-alt"></i>
                        <span>Laporan Nilai</span>
                    </a>

                @elseif(Auth::user()->role->name == 'ortu')
                    <a href="{{ route('ortu.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('ortu.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-user-graduate"></i>
                        <span>Data Anak</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-credit-card"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="#" class="mobile-nav-item">
                        <i class="fas fa-file-alt"></i>
                        <span>E-Raport</span>
                    </a>
                @endif

                <!-- Logout -->
                <div class="mobile-nav-divider"></div>
                <a href="{{ route('logout') }}" class="mobile-nav-item text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Desktop Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky">
                    <div class="sidebar-header">
                        <div class="user-avatar">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-img">
                        </div>
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->role->display_name }}</div>
                    </div>

                    <ul class="nav flex-column">
                        @if(Auth::user()->role->name == 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="masterDataDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-database"></i>
                                    <span>Master Data</span>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="masterDataDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.mata-pelajaran.index') }}"><i class="fas fa-book"></i> Mata Pelajaran</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.kelas.index') }}"><i class="fas fa-users"></i> Kelas</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.tahun-akademik.index') }}"><i class="fas fa-calendar-check"></i> Tahun Akademik</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.guru.index') }}">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>Data Guru</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.siswa.index') }}">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Data Siswa</span>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="jadwalDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Pembelajaran</span>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="jadwalDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.waktu-mengajar.index') }}"><i class="fas fa-clock"></i> Waktu Mengajar</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.jadwal-pelajaran.index') }}"><i class="fas fa-calendar-week"></i> Jadwal Pelajaran</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.materi.index') }}"><i class="fas fa-book-open"></i> Materi</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.pembayaran.index') }}">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Pembayaran</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.penggajian.index') }}">
                                    <i class="fas fa-wallet"></i>
                                    <span>Penggajian</span>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="penilaianDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-clipboard-check"></i>
                                    <span>Penilaian</span>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="penilaianDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.kategori-nilai.index') }}"><i class="fas fa-tags"></i> Kategori Nilai</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.penilaian.index') }}"><i class="fas fa-clipboard-list"></i> Penilaian</a></li>
                                </ul>
                            </li>
                        @elseif(Auth::user()->role->name == 'guru')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('guru.dashboard') }}">
                                    <i class="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Jadwal Mengajar</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-clipboard-list"></i>
                                    <span>Input Nilai</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-file-alt"></i>
                                    <span>Laporan Nilai</span>
                                </a>
                            </li>
                        @elseif(Auth::user()->role->name == 'ortu')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('ortu.dashboard') }}">
                                    <i class="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Data Anak</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Pembayaran</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-file-alt"></i>
                                    <span>E-Raport</span>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item" style="margin-top: 30px; border-top: 1px solid #e9ecef; padding-top: 10px;">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="pt-3 pb-2 mb-3">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <!-- jQuery (HARUS DIMUAT PERTAMA) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const navLinks = document.querySelectorAll('.sidebar .nav-link:not(.dropdown-toggle)');

            navLinks.forEach(link => {
                if (link.href === currentUrl) {
                    link.classList.add('active');

                    // If it's inside a dropdown, also expand the dropdown
                    const dropdown = link.closest('.dropdown');
                    if (dropdown) {
                        const dropdownToggle = dropdown.querySelector('.dropdown-toggle');
                        const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                        if (dropdownToggle && dropdownMenu) {
                            dropdownToggle.classList.add('active');
                            dropdownMenu.classList.add('show');
                            dropdownToggle.setAttribute('aria-expanded', 'true');
                        }
                    }
                }
            });

            // Handle dropdown toggle clicks
            const dropdownToggles = document.querySelectorAll('.sidebar .dropdown-toggle');

            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const dropdownMenu = this.nextElementSibling;
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';

                    // Close all other dropdowns first
                    dropdownToggles.forEach(otherToggle => {
                        if (otherToggle !== this) {
                            const otherMenu = otherToggle.nextElementSibling;
                            if (otherMenu) {
                                otherMenu.classList.remove('show');
                                otherToggle.setAttribute('aria-expanded', 'false');
                            }
                        }
                    });

                    // Toggle current dropdown
                    if (dropdownMenu) {
                        if (isExpanded) {
                            dropdownMenu.classList.remove('show');
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            dropdownMenu.classList.add('show');
                            this.setAttribute('aria-expanded', 'true');
                        }
                    }
                });
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.sidebar .dropdown')) {
                    dropdownToggles.forEach(toggle => {
                        const menu = toggle.nextElementSibling;
                        if (menu) {
                            menu.classList.remove('show');
                            toggle.setAttribute('aria-expanded', 'false');
                        }
                    });
                }
            });

            // Mobile sidebar functionality
            const mobileDropdownToggles = document.querySelectorAll('.mobile-nav-item.dropdown-toggle');

            mobileDropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const targetId = this.getAttribute('data-bs-target');
                    const targetElement = document.querySelector(targetId);
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';

                    // Close all other dropdowns first
                    mobileDropdownToggles.forEach(otherToggle => {
                        if (otherToggle !== this) {
                            const otherTargetId = otherToggle.getAttribute('data-bs-target');
                            const otherTargetElement = document.querySelector(otherTargetId);
                            if (otherTargetElement) {
                                otherTargetElement.classList.remove('show');
                                otherToggle.setAttribute('aria-expanded', 'false');
                            }
                        }
                    });

                    // Toggle current dropdown
                    if (targetElement) {
                        if (isExpanded) {
                            targetElement.classList.remove('show');
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            targetElement.classList.add('show');
                            this.setAttribute('aria-expanded', 'true');
                        }
                    }
                });
            });

            // Auto-expand mobile dropdowns that contain active items
            const activeMobileSubitems = document.querySelectorAll('.mobile-nav-subitem.active');
            activeMobileSubitems.forEach(activeItem => {
                const parentDropdown = activeItem.closest('.mobile-nav-dropdown');
                if (parentDropdown) {
                    const dropdownToggle = parentDropdown.querySelector('.dropdown-toggle');
                    const dropdownMenu = parentDropdown.querySelector('.collapse');
                    if (dropdownToggle && dropdownMenu) {
                        dropdownMenu.classList.add('show');
                        dropdownToggle.setAttribute('aria-expanded', 'true');
                    }
                }
            });

            // Close mobile sidebar when clicking outside
            document.addEventListener('click', function(e) {
                const mobileSidebar = document.getElementById('mobileSidebar');
                const sidebarToggle = document.querySelector('[data-bs-target="#mobileSidebar"]');

                if (mobileSidebar && sidebarToggle) {
                    if (!mobileSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        const offcanvasInstance = bootstrap.Offcanvas.getInstance(mobileSidebar);
                        if (offcanvasInstance) {
                            offcanvasInstance.hide();
                        }
                    }
                }
            });

            // Close mobile sidebar when clicking on menu items (except dropdowns)
            const mobileNavItems = document.querySelectorAll('.mobile-nav-item:not(.dropdown-toggle), .mobile-nav-subitem');
            mobileNavItems.forEach(item => {
                item.addEventListener('click', function() {
                    const mobileSidebar = document.getElementById('mobileSidebar');
                    if (mobileSidebar && window.innerWidth <= 768) {
                        const offcanvasInstance = bootstrap.Offcanvas.getInstance(mobileSidebar);
                        if (offcanvasInstance) {
                            setTimeout(() => {
                                offcanvasInstance.hide();
                            }, 150);
                        }
                    }
                });
            });

            // Mobile sidebar functionality
            const mobileDropdownToggles = document.querySelectorAll('.mobile-nav-item.dropdown-toggle');

            mobileDropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const targetId = this.getAttribute('data-bs-target');
                    const targetElement = document.querySelector(targetId);
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';

                    // Close all other dropdowns first
                    mobileDropdownToggles.forEach(otherToggle => {
                        if (otherToggle !== this) {
                            const otherTargetId = otherToggle.getAttribute('data-bs-target');
                            const otherTargetElement = document.querySelector(otherTargetId);
                            if (otherTargetElement) {
                                otherTargetElement.classList.remove('show');
                                otherToggle.setAttribute('aria-expanded', 'false');
                            }
                        }
                    });

                    // Toggle current dropdown
                    if (targetElement) {
                        if (isExpanded) {
                            targetElement.classList.remove('show');
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            targetElement.classList.add('show');
                            this.setAttribute('aria-expanded', 'true');
                        }
                    }
                });
            });

            // Auto-expand mobile dropdowns that contain active items
            const activeMobileSubitems = document.querySelectorAll('.mobile-nav-subitem.active');
            activeMobileSubitems.forEach(activeItem => {
                const parentDropdown = activeItem.closest('.mobile-nav-dropdown');
                if (parentDropdown) {
                    const dropdownToggle = parentDropdown.querySelector('.dropdown-toggle');
                    const dropdownMenu = parentDropdown.querySelector('.collapse');
                    if (dropdownToggle && dropdownMenu) {
                        dropdownMenu.classList.add('show');
                        dropdownToggle.setAttribute('aria-expanded', 'true');
                    }
                }
            });

            // Close mobile sidebar when clicking outside
            document.addEventListener('click', function(e) {
                const mobileSidebar = document.getElementById('mobileSidebar');
                const sidebarToggle = document.querySelector('[data-bs-target="#mobileSidebar"]');

                if (mobileSidebar && sidebarToggle) {
                    if (!mobileSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        const offcanvasInstance = bootstrap.Offcanvas.getInstance(mobileSidebar);
                        if (offcanvasInstance) {
                            offcanvasInstance.hide();
                        }
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
