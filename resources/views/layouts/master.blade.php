<!DOCTYPE html>
<html dir="ltr" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />

    <title>BPJS KELUHAN</title>

    <!-- CSS -->
    <link href="{{ asset('assets/libs/chartist/dist/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/extra-libs/c3/c3.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/extra-libs/jvector/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">

    <style>
        :root {
            --bpjs-blue: #1f6feb;
            --bpjs-blue-dark: #1d4ed8;
            --bpjs-cyan: #20c4b4;
            --bpjs-dark: #223142;
            --bpjs-bg: #f4f7fb;
            --bpjs-text: #1f2937;
            --bpjs-muted: #6b7280;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: var(--bpjs-bg);
        }

        body {
            font-family: "Segoe UI", sans-serif;
        }

        #main-wrapper {
            min-height: 100vh;
            background: var(--bpjs-bg);
        }

        /* TOPBAR */
        .topbar {
            position: relative;
            z-index: 20;
        }

        .topbar .top-navbar {
            min-height: 68px;
            background: linear-gradient(90deg, var(--bpjs-blue), var(--bpjs-cyan)) !important;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            padding: 0;
        }

        .topbar .navbar-header {
            width: 250px;
            min-width: 250px;
            height: 68px;
            background: var(--bpjs-dark) !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            text-decoration: none !important;
            min-width: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-title {
            color: #fff !important;
            font-size: 17px;
            font-weight: 700;
            white-space: nowrap;
        }

        .brand-subtitle {
            color: rgba(255,255,255,0.88) !important;
            font-size: 12px;
            white-space: nowrap;
        }

        .sidebartoggler {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            flex-shrink: 0;
        }

        .sidebartoggler i,
        .nav-toggler i {
            color: #fff !important;
            font-size: 22px;
        }

        /* SIDEBAR FORCE FULL COLOR */
        .left-sidebar {
            background: linear-gradient(180deg, #1f6feb 0%, #20c4b4 100%) !important;
            background-color: #1f6feb !important;
            box-shadow: 4px 0 18px rgba(0,0,0,0.08);
            opacity: 1 !important;
            filter: none !important;
        }

        .left-sidebar .scroll-sidebar {
            background: linear-gradient(180deg, #1f6feb 0%, #20c4b4 100%) !important;
            background-color: #1f6feb !important;
            opacity: 1 !important;
            filter: none !important;
            min-height: calc(100vh - 68px);
            padding: 18px 14px 24px;
        }

        .left-sidebar::before,
        .left-sidebar::after,
        .scroll-sidebar::before,
        .scroll-sidebar::after {
            display: none !important;
            content: none !important;
        }

        .left-sidebar,
        .left-sidebar .sidebar-nav,
        .left-sidebar .sidebar-nav ul,
        .left-sidebar .sidebar-nav ul li,
        .left-sidebar #sidebarnav {
            background: transparent !important;
            background-color: transparent !important;
            opacity: 1 !important;
            filter: none !important;
        }

        .left-sidebar * {
            opacity: 1 !important;
            filter: none !important;
        }

        .left-sidebar .nav-small-cap {
            display: block !important;
            color: rgba(255,255,255,0.82) !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin: 18px 10px 10px !important;
            padding: 0 !important;
        }

        .left-sidebar .sidebar-item {
            margin-bottom: 8px;
        }

        .left-sidebar .sidebar-link {
            display: flex !important;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 14px 16px !important;
            margin: 0 !important;
            border-radius: 14px !important;
            color: #ffffff !important;
            background: transparent !important;
            text-decoration: none !important;
            transition: all .25s ease;
            font-size: 16px !important;
            font-weight: 500 !important;
            position: relative;
        }

        .left-sidebar .sidebar-link i {
            color: #ffffff !important;
            font-size: 22px !important;
            min-width: 24px;
            text-align: center;
        }

        .left-sidebar .sidebar-link span,
        .left-sidebar .sidebar-link .hide-menu {
            color: #ffffff !important;
            display: inline !important;
            visibility: visible !important;
        }

        .left-sidebar .sidebar-link:hover {
            background: rgba(255,255,255,0.14) !important;
            transform: translateX(3px);
        }

        .left-sidebar .sidebar-item.active > .sidebar-link,
        .left-sidebar .sidebar-item.selected > .sidebar-link,
        .left-sidebar .sidebar-link.active {
            background: rgba(255,255,255,0.22) !important;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            font-weight: 700 !important;
        }

        .left-sidebar .sidebar-item.active > .sidebar-link::before,
        .left-sidebar .sidebar-item.selected > .sidebar-link::before,
        .left-sidebar .sidebar-link.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            bottom: 10px;
            width: 4px;
            border-radius: 8px;
            background: #ffffff;
        }

        .left-sidebar .logout-link,
        .left-sidebar .logout-link i,
        .left-sidebar .logout-link span {
            color: #fff1a8 !important;
        }

        .left-sidebar .logout-link:hover {
            background: rgba(255,255,255,0.12) !important;
        }

        /* CONTENT */
        .page-wrapper {
            background: var(--bpjs-bg);
            min-height: calc(100vh - 68px);
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1 1 auto;
            padding: 24px 0;
        }

        .container-fluid {
            padding-top: 0;
        }

        .card,
        .custom-card,
        .widget-content,
        .stats-box {
            border-radius: 18px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: none;
        }

        .footer {
            background: #ffffff;
            border-top: 1px solid #eaeaea;
            color: var(--bpjs-muted);
            padding: 15px;
            margin-top: auto;
        }

        @media (max-width: 991.98px) {
            .topbar .navbar-header {
                width: 100%;
                min-width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .brand-title {
                font-size: 15px;
            }

            .brand-subtitle {
                font-size: 10px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header">
                    <a class="nav-toggler d-block d-md-none" href="javascript:void(0)">
                        <i class="ti-menu ti-close"></i>
                    </a>

                    <a href="{{ url('/') }}" class="brand-wrap">
                        <div class="brand-text">
                            <span class="brand-title">BPJS Kesehatan</span>
                            <span class="brand-subtitle">Sistem Keluhan Peserta</span>
                        </div>
                    </a>

                    <a class="sidebartoggler d-none d-md-flex" href="javascript:void(0)">
                        <i class="mdi mdi-menu"></i>
                    </a>
                </div>
            </nav>
        </header>

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div class="page-wrapper">
            <div class="main-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <footer class="footer text-center">
                © 2026 BPJS Kesehatan - Sistem Keluhan Peserta
            </footer>
        </div>
    </div>

    <!-- JS Files -->
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/app.init.js') }}"></script>
    <script src="{{ asset('assets/dist/js/app-style-switcher.js') }}"></script>
    <script src="{{ asset('assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/sparkline/sparkline.js') }}"></script>
    <script src="{{ asset('assets/dist/js/waves.js') }}"></script>
    <script src="{{ asset('assets/dist/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/dist/js/custom.min.js') }}"></script>
    <script src="{{ asset('assets/libs/chartist/dist/chartist.min.js') }}"></script>
    <script src="{{ asset('assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/c3/d3.min.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/c3/c3.min.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/jvector/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/jvector/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('assets/dist/js/pages/dashboards/dashboard1.js') }}"></script>
    <script src="{{ asset('assets/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/pages/datatable/datatable-advanced.init.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "Berhasil",
                text: "{{ session('success') }}",
                showConfirmButton: true
            });
        @elseif (session('error'))
            Swal.fire({
                icon: "error",
                title: "Gagal!",
                text: "{{ session('error') }}",
                showConfirmButton: true
            });
        @endif

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.querySelector('.left-sidebar');
            const scrollSidebar = document.querySelector('.scroll-sidebar');

            if (sidebar) {
                sidebar.style.background = 'linear-gradient(180deg, #1f6feb 0%, #20c4b4 100%)';
                sidebar.style.backgroundColor = '#1f6feb';
                sidebar.style.opacity = '1';
                sidebar.style.filter = 'none';
            }

            if (scrollSidebar) {
                scrollSidebar.style.background = 'linear-gradient(180deg, #1f6feb 0%, #20c4b4 100%)';
                scrollSidebar.style.backgroundColor = '#1f6feb';
                scrollSidebar.style.opacity = '1';
                scrollSidebar.style.filter = 'none';
            }
        });
    </script>

    @yield('scripts')
</body>
</html>