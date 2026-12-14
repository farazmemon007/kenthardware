{{-- @include('admin_panel.layout.header') --}}

{{-- @yield('content')
@include('admin_panel.layout.footer') --}}



<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <style>
        /* =========================================================
           ERP Mega Menu & Navbar Responsive Styling
           ========================================================= */
        .rt_nav_header.horizontal-layout .nav-bottom {
            position: relative;
        }

        /* Base Submenu Styling */
        .nav-item .submenu,
        .mega-menu .submenu {
            background: #ffffff;
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1), 0 2px 6px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f6;
            z-index: 1050;
        }

        .mega-menu .category-heading {
            font-size: 13px;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #f1f5f9;
            text-transform: capitalize;
            letter-spacing: 0.2px;
        }

        .nav-item .submenu-item li,
        .mega-menu .submenu-item li {
            margin-bottom: 3px;
            list-style: none;
        }

        .nav-item .submenu-item li a,
        .mega-menu .submenu-item li a {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            padding: 5px 8px;
            border-radius: 6px;
            transition: all 0.18s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-item .submenu-item li a i,
        .mega-menu .submenu-item li a i {
            font-size: 13px;
            margin-right: 8px;
            color: #3b82f6;
            min-width: 18px;
            text-align: center;
            transition: color 0.18s ease;
        }

        .nav-item .submenu-item li a:hover,
        .mega-menu .submenu-item li a:hover {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
            padding-left: 10px;
        }

        .nav-item .submenu-item li a:hover i,
        .mega-menu .submenu-item li a:hover i {
            color: #1d4ed8;
        }

        /* Desktop Mega Menu Positioning */
        @media (min-width: 992px) {
            .page-navigation > .nav-item.mega-menu,
            .rt_nav_header .page-navigation > .nav-item.mega-menu,
            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item.mega-menu {
                position: static !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation {
                flex-wrap: nowrap !important;
            }

            .mega-menu .submenu {
                position: absolute !important;
                top: 100% !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                width: max-content !important;
                max-width: 98vw !important;
                right: auto !important;
                padding: 16px 20px !important;
                border-radius: 10px !important;
                box-shadow: 0 14px 35px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04) !important;
                border: 1px solid #eef2f6 !important;
            }

            .mega-menu .submenu::before {
                content: '' !important;
                position: absolute !important;
                top: -8px !important;
                left: 0 !important;
                right: 0 !important;
                height: 8px !important;
            }

            .mega-menu .col-group-wrapper {
                display: flex !important;
                flex-wrap: nowrap !important;
                gap: 0 !important;
                margin: 0 !important;
                align-items: stretch !important;
            }

            .mega-menu .col-group {
                width: 215px !important;
                flex: 0 0 215px !important;
                min-width: 215px !important;
                max-width: 215px !important;
                padding: 0 16px !important;
                border-right: 1px solid #f1f5f9 !important;
                margin: 0 !important;
            }

            .mega-menu .col-group:last-child {
                border-right: none !important;
            }

            /* Regular Submenu Right Alignment for last items to prevent screen overflow */
            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item:nth-last-child(-n+3):not(.mega-menu) .submenu {
                left: auto !important;
                right: 0 !important;
            }
        }

        /* Mobile / Tablet: Desktop Navbar is completely hidden in favor of Native App Bar */
        @media (max-width: 991.98px) {
            .rt_nav_header.horizontal-layout,
            .rt_nav_header.horizontal-layout .nav-bottom,
            .nav-bottom,
            .product-nav-inline {
                display: none !important;
                height: 0 !important;
                overflow: hidden !important;
                visibility: hidden !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item {
                display: block !important;
                width: 100% !important;
                border-bottom: 1px solid #e2e8f0 !important;
                margin: 0 !important;
                position: relative !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item > .nav-link {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                padding: 13px 8px !important;
                font-size: 15px !important;
                font-weight: 700 !important;
                color: #0f172a !important;
                text-decoration: none !important;
                width: 100% !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item > .nav-link .menu-title {
                display: inline-block !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item > .nav-link i.menu_icon {
                font-size: 16px !important;
                margin-right: 12px !important;
                color: #2563eb !important;
                min-width: 22px !important;
                text-align: center !important;
                flex-shrink: 0 !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item > .nav-link .menu-arrow {
                font-size: 11px !important;
                color: #94a3b8 !important;
                transition: transform 0.25s ease !important;
                margin-left: auto !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item.show-submenu > .nav-link .menu-arrow {
                transform: rotate(180deg) !important;
                color: #2563eb !important;
            }

            /* Submenu hidden by default on mobile, shown when .show-submenu is toggled */
            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item .submenu {
                display: none !important;
                position: static !important;
                top: auto !important;
                left: auto !important;
                right: auto !important;
                transform: none !important;
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                border: 1px solid #e2e8f0 !important;
                background: #f8fafc !important;
                border-radius: 8px !important;
                padding: 10px 14px !important;
                margin: 0 0 12px 0 !important;
            }

            .rt_nav_header.horizontal-layout .nav-bottom .page-navigation > .nav-item.show-submenu .submenu {
                display: block !important;
            }

            .mega-menu .col-group-wrapper {
                display: flex !important;
                flex-direction: column !important;
                gap: 12px !important;
                margin: 0 !important;
            }

            .mega-menu .col-group {
                width: 100% !important;
                max-width: 100% !important;
                border-right: none !important;
                border-bottom: 1px dashed #cbd5e1 !important;
                padding: 0 0 10px 0 !important;
                margin: 0 !important;
            }

            .mega-menu .col-group:last-child {
                border-bottom: none !important;
                padding-bottom: 0 !important;
            }

            .nav-item .submenu-item,
            .mega-menu .submenu-item {
                padding-left: 0 !important;
                margin-bottom: 0 !important;
            }

            .nav-item .submenu-item li a,
            .mega-menu .submenu-item li a {
                padding: 8px 10px !important;
                font-size: 14px !important;
                color: #334155 !important;
                display: flex !important;
                align-items: center !important;
                border-radius: 6px !important;
            }

            .nav-item .submenu-item li a:active,
            .mega-menu .submenu-item li a:active {
                background: #eff6ff !important;
                color: #1d4ed8 !important;
            }
        }
    </style>
    <!--=========================*
                Met Data
    *===========================-->
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Zare Bootstrap 4 Admin Template">

    <!--=========================*
              Page Title
    *===========================-->
    <title>{{ \App\Models\Setting::get('company_name', 'prowave technogies') }}</title>

    <!--=========================*
                Favicon
    *===========================-->

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/themify-icons.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/ionicons.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/et-line.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('assets/css/flag-icon.min.css') }}">
    <script src="{{ asset('assets/js/modernizr-2.8.3.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/metisMenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slicknav.min.css') }}">
    @if(request()->is('home') || request()->is('dashboard'))
        <link rel="stylesheet" href="{{ asset('assets/vendors/am-charts/css/am-charts.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/vendors/charts/morris-bundle/morris.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/vendors/charts/c3charts/c3.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/vendors/data-table/css/jquery.dataTables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/data-table/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/data-table/css/responsive.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/data-table/css/responsive.jqueryui.min.css') }}">
    {{-- Removed Duplicate External CDN Scripts (BS5/jQuery) to prevent conflicts with Template BS4 --}}
    {{-- Online Links --}}
  
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/brands.min.css') }}">
    {{-- Select2 CSS - Local --}}
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/css/select2.min.css') }}">

    {{-- SweetAlert2 CSS - Local --}}
    <link rel="stylesheet" href="{{ asset('assets/vendors/sweetalert2/css/sweetalert2.min.css') }}">

    {{-- Google Fonts - Plus Jakarta Sans, Inter & JetBrains Mono for Clean Modern SaaS UI --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Flatpickr CSS for custom date formats --}}
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> -->
    <link rel="stylesheet" href="{{ asset('assets/css/flatpickr.min.css') }}">

    {{-- ✅ Universal Responsive CSS - Cached for speed --}}
    <link rel="stylesheet" href="/assets/css/responsive.css?v=2.2">

    <style id="mobile-app-core-styles">
        /* ============================================================
           BULLETPROOF CRITICAL MOBILE APP STYLES (Android Native / Odoo / QuickBooks)
           ============================================================ */
        @media (min-width: 992px) {
            .app-mobile-topbar,
            .app-mobile-drawer,
            .app-mobile-drawer-backdrop,
            .app-mobile-bottom-bar {
                display: none !important;
            }
        }

        @media (max-width: 991.98px) {
            /* Mobile Body & Container Reset */
            body {
                padding-top: 60px !important;
                padding-bottom: 78px !important;
                background: #f8fafc !important;
                overflow-x: hidden !important;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
                -webkit-font-smoothing: antialiased;
            }
            body.cycle-count-screen,
            body.no-topbar {
                padding-top: 0 !important;
                background: #0b1329 !important;
            }
            body.cycle-count-screen .container-scroller,
            body.cycle-count-screen .app-page-body,
            body.product-page-body.cycle-count-screen .app-page-body {
                padding-top: 0 !important;
                margin-top: 0 !important;
            }
            .container-scroller {
                overflow-x: hidden !important;
                width: 100% !important;
            }
            .app-page-body {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
                min-height: auto !important;
            }
            footer {
                display: none !important;
            }

            /* 1. Android / Flutter Top App Bar (Sleek 60px AppBar) */
            .app-mobile-topbar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                height: 60px !important;
                background: #090e1a !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
                z-index: 1040 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 0 14px !important;
                margin: 0 !important;
            }
            .app-mobile-btn-hamburger {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.08);
                border: none;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                padding: 0;
                cursor: pointer;
            }
            .app-mobile-btn-hamburger .hamburger-bar {
                width: 20px;
                height: 2.2px;
                background-color: #ffffff;
                border-radius: 2px;
            }
            .app-mobile-logo-badge {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: #0d1527;
                border: 1.5px solid rgba(255, 255, 255, 0.25);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 900;
                font-size: 15px;
                color: #ffffff;
                flex-shrink: 0;
            }
            .app-mobile-brand-title {
                font-size: 16px !important;
                font-weight: 800 !important;
                color: #ffffff !important;
                line-height: 1.2;
                max-width: 200px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                display: block;
            }
            .app-mobile-brand-sub {
                font-size: 11px !important;
                font-weight: 600 !important;
                color: #94a3b8 !important;
                letter-spacing: 0.3px;
                display: block;
                margin-top: 1px;
            }
            .app-mobile-pos-pill {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                color: #ffffff !important;
                border-radius: 20px;
                padding: 5px 12px;
                font-size: 12px;
                font-weight: 800;
                display: inline-flex;
                align-items: center;
                gap: 5px;
            }
            .app-mobile-icon-btn {
                width: 38px;
                height: 38px;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.08);
                border: none;
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
            }
            .app-mobile-profile-avatar {
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: linear-gradient(135deg, #2563eb, #1d4ed8);
                border: 2px solid rgba(255, 255, 255, 0.4);
                color: #ffffff;
                font-size: 14.5px;
                font-weight: 900;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                cursor: pointer;
            }

            /* 2. Android Off-canvas Slide Drawer */
            .app-mobile-drawer {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                bottom: 0 !important;
                width: 85vw !important;
                max-width: 320px !important;
                z-index: 99999 !important;
                background: #0f172a !important;
                color: #f8fafc !important;
                overflow-y: auto !important;
                -webkit-overflow-scrolling: touch !important;
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.5) !important;
                transform: translateX(-100%) !important;
                transition: transform 0.28s ease !important;
                display: none;
            }
            body.drawer-open .app-mobile-drawer {
                display: block !important;
                transform: translateX(0) !important;
            }
            .app-mobile-drawer-backdrop {
                position: fixed !important;
                inset: 0 !important;
                background: rgba(0, 0, 0, 0.65) !important;
                backdrop-filter: blur(4px) !important;
                -webkit-backdrop-filter: blur(4px) !important;
                z-index: 99998 !important;
                display: none;
                opacity: 0;
                transition: opacity 0.25s ease;
            }
            body.drawer-open .app-mobile-drawer-backdrop {
                display: block !important;
                opacity: 1 !important;
            }
            body.drawer-open {
                overflow: hidden !important;
            }

            /* Drawer Header */
            .app-drawer-user-card {
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                padding: 20px 16px 14px 16px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .app-drawer-avatar {
                width: 44px;
                height: 44px;
                border-radius: 50%;
                background: linear-gradient(135deg, #3b82f6, #1d4ed8);
                border: 2px solid rgba(255, 255, 255, 0.25);
                color: #ffffff;
                font-size: 18px;
                font-weight: 800;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .app-drawer-user-name {
                font-size: 14.5px;
                font-weight: 700;
                color: #ffffff;
                margin: 0;
            }
            .app-drawer-close-btn {
                background: rgba(255, 255, 255, 0.1);
                border: none;
                color: #ffffff;
                width: 32px;
                height: 32px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            /* Drawer Quick Shortcuts */
            .app-drawer-quick-actions {
                padding: 10px 12px;
                background: #111c33;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            }
            .app-drawer-quick-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                text-decoration: none !important;
            }
            .app-drawer-quick-btn .quick-icon {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
                font-size: 15px;
            }
            .app-drawer-quick-btn span {
                font-size: 10.5px;
                font-weight: 600;
                color: #cbd5e1;
            }
            .bg-indigo { background: #4f46e5; }
            .bg-emerald { background: #059669; }
            .bg-sky { background: #0284c7; }
            .bg-amber { background: #d97706; }

            /* Drawer Menu List */
            .app-drawer-menu-list {
                list-style: none;
                padding: 8px 10px 30px 10px;
                margin: 0;
            }
            .app-drawer-item {
                margin-bottom: 2px;
            }
            .app-drawer-link {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 10px 12px;
                border-radius: 8px;
                color: #cbd5e1 !important;
                font-size: 13.5px;
                font-weight: 600;
                text-decoration: none !important;
                transition: all 0.15s ease;
            }
            .app-drawer-link:active,
            .app-drawer-item.active .app-drawer-link {
                background: #1e293b;
                color: #38bdf8 !important;
            }
            .app-menu-icon {
                font-size: 15px;
                width: 24px;
                text-align: center;
                margin-right: 10px;
                color: #94a3b8;
            }
            .app-drawer-submenu {
                display: none;
                padding: 4px 8px 6px 34px;
            }
            .app-drawer-item.submenu-open .app-drawer-submenu {
                display: block;
            }
            .app-drawer-item.submenu-open .app-drawer-arrow {
                transform: rotate(90deg);
            }
            .app-drawer-arrow {
                font-size: 10px;
                color: #64748b;
                transition: transform 0.2s ease;
            }
            .app-drawer-sublink {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 7px 10px;
                color: #94a3b8 !important;
                font-size: 12.5px;
                text-decoration: none !important;
                border-radius: 6px;
            }
            .app-drawer-sublink:active {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.05);
            }

            /* 3. Android Material 3 Bottom Navigation Bar (Flutter Style) */
            .app-mobile-bottom-bar {
                position: fixed !important;
                bottom: 0 !important;
                left: 0 !important;
                right: 0 !important;
                height: 68px !important;
                background: #ffffff !important;
                border-top: 1.5px solid #e2e8f0 !important;
                box-shadow: 0 -4px 20px rgba(15, 23, 42, 0.08) !important;
                z-index: 1030 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-around !important;
                padding: 4px 6px !important;
                margin: 0 !important;
            }
            .bottom-tab-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                height: 100%;
                color: #64748b;
                text-decoration: none !important;
                padding: 2px 0;
                cursor: pointer;
                border: none;
                background: transparent;
                -webkit-tap-highlight-color: transparent;
            }
            .bottom-tab-icon {
                font-size: 20px;
                line-height: 1;
                margin-bottom: 3px;
                width: 52px;
                height: 30px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
                color: #64748b;
            }
            .bottom-tab-label {
                font-size: 11.5px !important;
                font-weight: 700 !important;
                line-height: 1;
                color: #64748b;
                letter-spacing: 0.2px;
            }
            .bottom-tab-item.active .bottom-tab-icon {
                background: #dbeafe !important;
                color: #1d4ed8 !important;
                transform: scale(1.05);
            }
            .bottom-tab-item.active .bottom-tab-label {
                color: #1d4ed8 !important;
                font-weight: 900 !important;
            }
            .bottom-tab-item:active {
                transform: scale(0.94);
            }
        }
    </style>

    <style>
        .dropdown-toggle::after,
        .nav-link::after,
        .navbar-nav .nav-item .nav-link::after,
        .count-indicator::after {
            display: none !important;
            content: none !important;
        }
        .rt_nav_header.horizontal-layout .top_nav {
            background: #090e1a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.4) !important;
            height: 66px;
            padding: 0 12px;
        }
        .header-pw-badge {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: #0d1527;
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 900;
            font-size: 19px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
            margin-right: 12px;
        }
        .header-company-pill {
            background: rgba(30, 58, 138, 0.25);
            border: 1px solid rgba(59, 130, 246, 0.35);
            border-radius: 10px;
            padding: 6px 14px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 20px;
        }
        .header-support-btn {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(59, 130, 246, 0.45);
            border-radius: 10px;
            padding: 6px 14px;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .header-support-btn:hover {
            background: rgba(37, 99, 235, 0.25);
            border-color: rgba(96, 165, 250, 0.6);
            transform: translateY(-1px);
        }
        .header-online-pill {
            background: rgba(6, 78, 59, 0.6);
            border: 1px solid rgba(16, 185, 129, 0.4);
            border-radius: 10px;
            padding: 6px 14px;
            color: #34d399;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .online-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
            animation: pulseGlow 2s infinite;
        }
        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.7; }
        }

        /* Mobile Dropdown Fix */
        @media (max-width: 768px) {
            .rt_nav_header.horizontal-layout .top_nav {
                padding: 0 8px !important;
            }
            .top_nav .dropdown-menu {
                position: fixed !important;
                top: 60px !important;
                right: 8px !important;
                left: auto !important;
                min-width: 220px !important;
                max-width: calc(100vw - 16px) !important;
                z-index: 99999 !important;
                transform: none !important;
                box-shadow: 0 10px 35px rgba(0, 0, 0, 0.45) !important;
            }
            .header-pw-badge {
                width: 32px !important;
                height: 32px !important;
                font-size: 16px !important;
                margin-right: 6px !important;
            }
            .header-online-pill {
                padding: 5px 8px !important;
            }
        }

        /* Fix Navigation Overlapping Page Content Universally (Desktop) */
        @media (min-width: 992px) {
            .rt_nav_header.horizontal-layout {
                position: relative !important;
                z-index: 1020 !important;
                margin-bottom: 0 !important;
                width: 100% !important;
            }
            .rt_nav_header.horizontal-layout .nav-bottom,
            .rt_nav_header.horizontal-layout.fixed-on-scroll .nav-bottom {
                position: relative !important;
                top: auto !important;
                left: auto !important;
                right: auto !important;
                z-index: 1020 !important;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05) !important;
            }
        }

        /* =========================================================
           UNIVERSAL 100% FULL-WIDTH & CLEAN SCREEN FIT FOR ALL PAGES
           ========================================================= */
        html, body {
            width: 100% !important;
            min-height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .container-scroller {
            width: 100% !important;
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
        }

        /* Force 100% Screen Full-Width across All Pages & Data Tables (Eliminates 1140px boxed limits) */
        .container, .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            box-sizing: border-box !important;
        }

        /* Universal App Page Body - 100% Clean Fit with No Dead Space */
        .app-page-body {
            position: relative;
            width: 100% !important;
            max-width: 100% !important;
            min-height: calc(100vh - 65px);
            padding-top: 4px !important;
            padding-bottom: 10px !important;
            box-sizing: border-box;
            flex: 1 1 auto;
        }

        .main-content {
            position: relative !important;
            width: 100% !important;
            max-width: 100% !important;
            padding-top: 4px !important;
            padding-bottom: 10px !important;
            min-height: auto !important;
        }

        .main-content-inner {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
        }

        footer {
            display: none !important;
        }

        .sale-report-container,
        .report-page-container,
        .cat-page,
        .brand-page,
        .erp-page {
            padding-top: 6px !important;
        }

        .app-page-body > .card:first-child,
        .app-page-body > .container:first-child,
        .app-page-body > .container-fluid:first-child,
        .app-page-body > form:first-child {
            margin-top: 4px;
        }

        .page-header {
            margin-top: 2px !important;
            margin-bottom: 12px !important;
        }

        /* Modal & Backdrop Stacking Fix */
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
        .modal-dialog {
            z-index: 1061 !important;
            position: relative;
        }
        @media (max-width: 991px) {
            .app-page-body {
                padding-top: 60px !important;
                padding-bottom: 76px !important;
            }
            body.cycle-count-screen .app-page-body,
            body.product-page-body.cycle-count-screen .app-page-body {
                padding-top: 0 !important;
                margin-top: 0 !important;
            }
            .main-content {
                padding-top: 8px !important;
                padding-bottom: 8px !important;
            }
        }

        /* =========================================================
           Product Page Only: Single Compact Dark Strip Navbar Mode
           ========================================================= */
        body.product-page-body .rt_nav_header.product-navbar-mode {
            position: relative !important;
            z-index: 1020 !important;
            margin-bottom: 0 !important;
            width: 100% !important;
        }
        body.product-page-body .rt_nav_header.product-navbar-mode .top_nav {
            background: #090e1a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35) !important;
            height: 56px !important;
            min-height: 56px !important;
            padding: 0 16px !important;
            display: flex;
            align-items: center;
        }
        body.product-page-body .rt_nav_header.product-navbar-mode .header-pw-badge {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #0d1527;
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 900;
            font-size: 17px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
            margin-right: 10px;
        }
        body.product-page-body .header-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8 !important;
            font-size: 15px;
            text-decoration: none !important;
            transition: all 0.18s ease;
            cursor: pointer;
            background: transparent;
            border: none;
        }
        body.product-page-body .header-icon-btn:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08);
        }
        body.product-page-body .header-profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 14px;
            transition: all 0.18s ease;
            cursor: pointer;
        }
        body.product-page-body .header-profile-avatar:hover {
            border-color: #38bdf8;
            background: rgba(56, 189, 248, 0.1);
        }

        @media (min-width: 992px) {
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline {
                position: static !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex: 1 1 0% !important;
                min-width: 0 !important;
                height: 100% !important;
                overflow: visible !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .container-fluid {
                padding: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                height: 100% !important;
                width: 100% !important;
                min-width: 0 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: center !important;
                justify-content: center !important;
                list-style: none !important;
                padding: 0 !important;
                margin: 0 !important;
                gap: 0px !important;
                border: none !important;
                background: transparent !important;
                height: 100% !important;
                width: 100% !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item {
                position: relative !important;
                display: inline-flex !important;
                align-items: center !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                height: 100% !important;
                flex-shrink: 0 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link {
                display: inline-flex !important;
                align-items: center !important;
                padding: 4px 4px !important;
                border-radius: 6px !important;
                color: #ffffff !important;
                font-size: 10.8px !important;
                font-weight: 500 !important;
                transition: all 0.15s ease !important;
                text-decoration: none !important;
                white-space: nowrap !important;
                height: 30px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link i.menu_icon {
                font-size: 10.5px !important;
                margin-right: 3px !important;
                color: #ffffff !important;
                transition: color 0.15s ease !important;
                flex-shrink: 0 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-title {
                font-size: 10.8px !important;
                line-height: 1 !important;
                white-space: nowrap !important;
                color: #ffffff !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-arrow {
                font-size: 8px !important;
                margin-left: 2px !important;
                color: #ffffff !important;
                opacity: 0.9 !important;
                flex-shrink: 0 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item:hover > .nav-link,
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item.active > .nav-link {
                background: rgba(255, 255, 255, 0.08) !important;
                color: #ffffff !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item:hover > .nav-link i.menu_icon,
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item.active > .nav-link i.menu_icon {
                color: #38bdf8 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item .submenu {
                top: calc(100% + 2px) !important;
                z-index: 999999 !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item:nth-last-child(-n+3):not(.mega-menu) .submenu {
                left: auto !important;
                right: 0 !important;
            }
            /* Product Navbar Mega Menu: Must be static so submenu centers relative to the full header bar instead of the single button */
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item.mega-menu {
                position: static !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item.mega-menu .submenu {
                position: absolute !important;
                top: calc(100% + 2px) !important;
                left: 50% !important;
                right: auto !important;
                transform: translateX(-50%) !important;
                width: max-content !important;
                max-width: 96vw !important;
                z-index: 999999 !important;
            }
        }

        /* Large screens (>= 1450px): Comfortable padding & clear sizing */
        @media (min-width: 1450px) {
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation {
                gap: 2px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link {
                padding: 5px 8px !important;
                font-size: 12.5px !important;
                height: 34px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link i.menu_icon {
                font-size: 12px !important;
                margin-right: 5px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-title {
                font-size: 12.5px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-arrow {
                font-size: 9px !important;
                margin-left: 4px !important;
            }
        }

        /* Extra Large screens (>= 1550px): Full spacious styling */
        @media (min-width: 1550px) {
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation {
                gap: 4px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link {
                padding: 6px 11px !important;
                font-size: 13px !important;
                height: 36px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link i.menu_icon {
                font-size: 13px !important;
                margin-right: 7px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-title {
                font-size: 13px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link .menu-arrow {
                font-size: 10px !important;
                margin-left: 5px !important;
            }
        }

        @media (max-width: 991px) {
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline {
                position: fixed !important;
                top: 56px !important;
                left: 0 !important;
                right: 0 !important;
                background: #0d1527 !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
                max-height: calc(100vh - 56px) !important;
                overflow-y: auto !important;
                display: none !important;
                z-index: 1040 !important;
                padding: 12px 16px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline.header-toggled {
                display: block !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation {
                display: flex !important;
                flex-direction: column !important;
                gap: 4px !important;
            }
            body.product-page-body .rt_nav_header.product-navbar-mode .top_nav .product-nav-inline .page-navigation > .nav-item > .nav-link {
                color: #cbd5e1 !important;
                padding: 10px 12px !important;
            }
        }

        @media (min-width: 992px) {
            body.product-page-body .app-page-body {
                padding-top: 0px !important;
                min-height: calc(100vh - 56px) !important;
            }
        }
        @media (max-width: 991.98px) {
            body.product-page-body .app-page-body {
                padding-top: 60px !important;
                padding-bottom: 76px !important;
                min-height: calc(100vh - 60px) !important;
            }
            body.product-page-body.cycle-count-screen .app-page-body,
            body.cycle-count-screen .app-page-body {
                padding-top: 0 !important;
                margin-top: 0 !important;
                min-height: auto !important;
            }
        }
    </style>

    @vite(['resources/js/app.js'])

    <script>
        window.openPCodeModal = function(e) {
            if (e) {
                if (typeof e.preventDefault === 'function') e.preventDefault();
                if (typeof e.stopPropagation === 'function') e.stopPropagation();
            }
            if (typeof $ !== 'undefined') {
                $('.nav-item.show-submenu').removeClass('show-submenu');
                $('.rt_nav_header.horizontal-layout .nav-bottom').removeClass('header-toggled');
                $('.dropdown-menu').removeClass('show');
            }
            var modalEl = document.getElementById('pcodeModal');
            if (!modalEl) {
                console.error('P-Code Modal element (#pcodeModal) not found!');
                return false;
            }
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            if (typeof $ !== 'undefined' && typeof $(modalEl).modal === 'function') {
                $(modalEl).modal('show');
                return false;
            }
            if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal !== 'undefined') {
                var bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();
                return false;
            }
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            modalEl.removeAttribute('aria-hidden');
            modalEl.setAttribute('aria-modal', 'true');
            document.body.classList.add('modal-open');
            if (!document.querySelector('.modal-backdrop')) {
                var bd = document.createElement('div');
                bd.className = 'modal-backdrop fade show';
                bd.id = 'pcodeManualBackdrop';
                bd.onclick = function() { window.closePCodeModal(); };
                document.body.appendChild(bd);
            }
            return false;
        };

        window.closePCodeModal = function() {
            var modalEl = document.getElementById('pcodeModal');
            if (modalEl) {
                if (typeof $ !== 'undefined' && typeof $(modalEl).modal === 'function') {
                    $(modalEl).modal('hide');
                } else if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal !== 'undefined') {
                    var bsModal = bootstrap.Modal.getInstance(modalEl);
                    if (bsModal) bsModal.hide();
                }
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.setAttribute('aria-hidden', 'true');
                modalEl.removeAttribute('aria-modal');
            }
            document.body.classList.remove('modal-open');
            var bd = document.getElementById('pcodeManualBackdrop');
            if (bd) bd.remove();
            document.querySelectorAll('.modal-backdrop').forEach(function(b) { b.remove(); });
        };

        // Capture phase click listener on document
        document.addEventListener('click', function(e) {
            var btn = e.target.closest ? e.target.closest('.open-pcode-modal-btn') : null;
            if (btn) {
                e.preventDefault();
                e.stopPropagation();
                window.openPCodeModal(e);
            }
        }, true);
    </script>
</head>

@php
    $isDashboard = request()->routeIs('home') || request()->is('home') || request()->routeIs('dashboard') || (request()->is('dashboard') && !request()->is('web-orders/*'));
    $useCompactNavbar = true;
    $isProductPage = $useCompactNavbar;
    $isCycleCountIndex = request()->routeIs('cycle_count.*') || request()->is('cycle-count*');
@endphp
<body class="{{ $isProductPage ? 'product-page-body' : '' }} {{ $isCycleCountIndex ? 'cycle-count-screen no-topbar' : '' }}">
    <!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

    <!--=========================*
         Page Container
*===========================-->
    <div class="container-scroller">
        {{-- ✅ Mobile Native App Navigation (Visible on < 992px) --}}
        @include('admin_panel.layout.partials.mobile_app_header')
        @include('admin_panel.layout.partials.mobile_app_drawer')
        @include('admin_panel.layout.partials.mobile_app_bottom_bar')

        <!--=========================*
              Navigation (Desktop >= 992px)
    *===========================-->
        @if($isProductPage)
            <!--=========================*
                  Navigation: Product Page Single Compact Dark Strip Mode
            *===========================-->
            <nav class="rt_nav_header horizontal-layout col-lg-12 col-12 p-0 product-navbar-mode d-none d-lg-block">
                <div class="top_nav flex-grow-1" style="background: #090e1a !important;">
                    <div class="container-fluid px-2 px-md-3 px-xl-4 d-flex flex-row h-100 align-items-center justify-content-between position-relative" style="gap: 10px;">
                        
                        <!-- Left: Logo Only (Image 3) -->
                        <div class="d-flex align-items-center flex-shrink-0">
                            @php
                                $dynCompName = \App\Models\Setting::get('company_name', 'Kent Hardware');
                                $init1 = strtoupper(substr($dynCompName, 0, 1));
                                $init2 = strlen($dynCompName) > 1 ? strtoupper(substr($dynCompName, 1, 1)) : '';
                            @endphp
                            <a class="nav_logo d-flex align-items-center text-decoration-none" href="{{ url('/home') }}">
                                <div class="header-pw-badge">
                                    <span style="color: #ffffff;">{{ $init1 }}</span><span style="color: #a1a1aa;">{{ $init2 }}</span>
                                </div>
                                <div class="d-flex flex-column text-start justify-content-center">
                                    <span style="font-family: 'Outfit', sans-serif; font-size: 13.5px; font-weight: 800; color: #ffffff; line-height: 1.05; letter-spacing: -0.2px; max-width: 112px; white-space: normal;">{{ $dynCompName }}</span>
                                    <span style="font-size: 9.5px; font-weight: 700; color: #a1a1aa; letter-spacing: 0.8px; line-height: 1; margin-top: 2px;">Management</span>
                                </div>
                            </a>
                        </div>

                        <!-- Center: Navbar (Image 5 into Image 3's strip) -->
                        <div class="nav-bottom product-nav-inline">
                            <div class="container-fluid">
                                <ul class="nav page-navigation justify-content-center">
                                    @include('admin_panel.layout.partials.navigation_items')
                                </ul>
                            </div>
                        </div>

                        <!-- Right: Image 4 Icons (Settings + Notifications + Profile) + Mobile Toggler -->
                        <div class="d-flex align-items-center flex-shrink-0" style="gap: 8px;">
                            <!-- Settings -->
                            @canany(['settings.view', 'settings.read'])
                                <a href="{{ route('settings.index') }}" class="header-icon-btn d-flex align-items-center justify-content-center text-decoration-none" title="Settings">
                                    <i class="fas fa-cog"></i>
                                </a>
                            @endcanany

                            <!-- Notification Bell -->
                            <div class="dropdown position-relative" id="notificationLi">
                                <a class="header-icon-btn d-flex align-items-center justify-content-center text-decoration-none position-relative"
                                    id="notificationDropdown" href="#" data-toggle="dropdown" data-display="static"
                                    aria-expanded="false" title="Notifications">
                                    <i class="fas fa-bell"></i>
                                    <span class="badge badge-danger notification-badge"
                                        style="display: none; position: absolute; top: -2px; right: -2px; font-size: 9px; padding: 2px 4px; border-radius: 50%;">0</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list shadow-lg border-0"
                                    aria-labelledby="notificationDropdown"
                                    style="width: 320px; border-radius: 12px; margin-top: 10px; overflow: hidden; z-index: 99999;">
                                    <div class="dropdown-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center"
                                        style="border-radius: 12px 12px 0 0;">
                                        <p class="mb-0 font-weight-bold text-dark">NOTIFICATIONS</p>
                                    </div>
                                    <div id="notificationList" style="max-height: 350px; overflow-y: auto;">
                                        <div class="text-center p-4">
                                            <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                                        </div>
                                    </div>
                                    <div class="dropdown-footer text-center bg-light border-top p-2"
                                        style="position: sticky; bottom: 0; z-index: 10;">
                                        <a href="{{ route('notifications.index') }}"
                                            class="btn btn-primary btn-sm btn-block shadow-sm font-weight-bold">View
                                            All Notifications</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Dropdown -->
                            <div class="dropdown position-relative">
                                <a class="d-flex align-items-center justify-content-center p-0 text-decoration-none" 
                                   href="#" data-toggle="dropdown" data-display="static" id="profileDropdown" style="cursor: pointer;">
                                    <div class="header-profile-avatar">
                                        <i class="far fa-user"></i>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg p-2"
                                    aria-labelledby="profileDropdown" style="border-radius: 12px; margin-top: 10px; min-width: 220px; z-index: 99999;">
                                    <div class="px-3 py-2 border-bottom mb-2 bg-light rounded">
                                        <p class="mb-0 text-dark font-weight-bold" style="font-size: 13px;">{{ Auth::user()->name }}</p>
                                        <small class="text-muted text-break" style="font-size: 11px;">{{ Auth::user()->email ?? '' }}</small>
                                    </div>
                                    @canany(['settings.view', 'settings.read'])
                                        <a class="dropdown-item d-flex align-items-center text-dark font-weight-bold py-2 mb-1" href="{{ route('settings.index') }}" style="border-radius: 8px;">
                                            <i class="fas fa-cog text-secondary mr-2"></i> Settings
                                        </a>
                                    @endcanany
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger font-weight-bold py-2" style="border-radius: 8px; cursor: pointer;">
                                            <i class="fas fa-power-off text-danger mr-2"></i> Logout Account
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Mobile Hamburger Button -->
                            <button class="navbar-toggler align-self-center border-0 text-white ms-1 d-lg-none" type="button" id="mobileMenuToggler" style="font-size: 18px; outline: none; background: transparent; cursor: pointer; padding: 4px 8px !important;">
                                <i class="fas fa-bars" id="mobileMenuIcon"></i>
                            </button>
                        </div>

                    </div>
                </div>
            </nav>
        @else
            <!--=========================*
                  Navigation: Standard Global ERP Layout (All other pages - Desktop >= 992px)
            *===========================-->
            <nav class="rt_nav_header horizontal-layout col-lg-12 col-12 p-0 d-none d-lg-block">
                <div class="top_nav flex-grow-1" style="background: #090e1a !important;">
                    <div class="container-fluid px-3 px-md-4 d-flex flex-row h-100 align-items-center justify-content-between">
                        
                        <!-- Left: Dynamic Brand Logo + Company Name Pill -->
                        <div class="d-flex align-items-center">
                            @php
                                $dynCompName = \App\Models\Setting::get('company_name', 'Kent Hardware');
                                $init1 = strtoupper(substr($dynCompName, 0, 1));
                                $init2 = strlen($dynCompName) > 1 ? strtoupper(substr($dynCompName, 1, 1)) : '';
                            @endphp
                            <a class="nav_logo d-flex align-items-center text-decoration-none" href="{{ url('/home') }}">
                                <div class="header-pw-badge">
                                    <span style="color: #ffffff;">{{ $init1 }}</span><span style="color: #a1a1aa;">{{ $init2 }}</span>
                                </div>
                                <div class="d-flex flex-column text-start justify-content-center">
                                    <span style="font-family: 'Outfit', sans-serif; font-size: 16px; font-weight: 800; color: #ffffff; line-height: 1.15; letter-spacing: -0.2px;">{{ $dynCompName }}</span>
                                    <span style="font-size: 10.5px; font-weight: 700; color: #a1a1aa; letter-spacing: 1px; line-height: 1;">Management</span>
                                </div>
                            </a>

                            <!-- Company / Branch Pill -->
                            <div class="header-company-pill d-none d-lg-flex">
                                <i class="far fa-user" style="color: #38bdf8; font-size: 13px;"></i>
                                <span style="color: #f1f5f9; font-weight: 600; font-size: 13px;">{{ $dynCompName }}</span>
                            </div>
                        </div>

                        <!-- Right: Phone + Support + Online + Sun + Notification + Profile -->
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            
                            <!-- Phone Number -->
                            <a href="tel:+923173836223" class="d-none d-md-flex align-items-center text-decoration-none" style="gap: 8px; color: #ffffff; font-size: 13.5px; font-weight: 600;">
                                <div style="width: 26px; height: 26px; border-radius: 50%; background: #2563eb; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 11px; flex-shrink: 0;">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <span class="text-white">+92 317 3836223</span>
                            </a>

                            <!-- Vertical Divider -->
                            <div class="d-none d-md-block" style="height: 20px; width: 1px; background: rgba(255,255,255,0.18);"></div>

                            <!-- Support Button -->
                            <a href="https://wa.me/923173836223" target="_blank" class="header-support-btn d-none d-md-flex" title="Contact ProWave Support">
                                <i class="fas fa-headset" style="color: #38bdf8; font-size: 13.5px;"></i>
                                <span>Support</span>
                            </a>

                            <!-- Online Status Pill -->
                            <div class="header-online-pill">
                                <span class="online-dot"></span>
                                <span class="d-none d-sm-inline">Online</span>
                            </div>

                            <!-- Sun / Theme Toggle -->
                            <div class="d-none d-sm-flex align-items-center justify-content-center text-white-50" style="width: 28px; height: 28px; cursor: pointer; font-size: 15px;">
                                <i class="fas fa-sun"></i>
                            </div>

                            <!-- Settings Link -->
                            @canany(['settings.view', 'settings.read'])
                                <a href="{{ route('settings.index') }}" class="d-none d-sm-flex align-items-center justify-content-center text-white-50 text-decoration-none" style="width: 28px; height: 28px; font-size: 15px;" title="Settings">
                                    <i class="fas fa-cog" style="color: #94a3b8;"></i>
                                </a>
                            @endcanany

                            <!-- Notification Bell -->
                            <div class="dropdown position-relative" id="notificationLi">
                                <a class="d-flex align-items-center justify-content-center text-white-50 p-0 text-decoration-none"
                                    id="notificationDropdown" href="#" data-toggle="dropdown" data-display="static"
                                    aria-expanded="false" style="width: 32px; height: 32px; border-radius: 8px; cursor: pointer;">
                                    <i class="fas fa-bell" style="font-size: 16px; color: #94a3b8;"></i>
                                    <span class="badge badge-danger notification-badge"
                                        style="display: none; position: absolute; top: -2px; right: -2px; font-size: 9px; padding: 2px 4px; border-radius: 50%;">0</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list shadow-lg border-0"
                                    aria-labelledby="notificationDropdown"
                                    style="width: 320px; border-radius: 12px; margin-top: 10px; overflow: hidden;">
                                    <div class="dropdown-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center"
                                        style="border-radius: 12px 12px 0 0;">
                                        <p class="mb-0 font-weight-bold text-dark">NOTIFICATIONS</p>
                                    </div>
                                    <div id="notificationList" style="max-height: 350px; overflow-y: auto;">
                                        <div class="text-center p-4">
                                            <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                                        </div>
                                    </div>
                                    <div class="dropdown-footer text-center bg-light border-top p-2"
                                        style="position: sticky; bottom: 0; z-index: 10;">
                                        <a href="{{ route('notifications.index') }}"
                                            class="btn btn-primary btn-sm btn-block shadow-sm font-weight-bold">View
                                            All Notifications</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Dropdown -->
                            <div class="dropdown position-relative">
                                <a class="d-flex align-items-center justify-content-center p-0 text-decoration-none" 
                                   href="#" data-toggle="dropdown" data-display="static" id="profileDropdown" style="cursor: pointer;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 32px; height: 32px; border: 1.5px solid rgba(255,255,255,0.45); color: #ffffff; font-size: 14px; transition: all 0.2s;">
                                        <i class="far fa-user"></i>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg p-2"
                                    aria-labelledby="profileDropdown" style="border-radius: 12px; margin-top: 10px; min-width: 220px;">
                                    <div class="px-3 py-2 border-bottom mb-2 bg-light rounded">
                                        <p class="mb-0 text-dark font-weight-bold" style="font-size: 13px;">{{ Auth::user()->name }}</p>
                                        <small class="text-muted text-break" style="font-size: 11px;">{{ Auth::user()->email ?? '' }}</small>
                                    </div>
                                    @canany(['settings.view', 'settings.read'])
                                        <a class="dropdown-item d-flex align-items-center text-dark font-weight-bold py-2 mb-1" href="{{ route('settings.index') }}" style="border-radius: 8px;">
                                            <i class="fas fa-cog text-secondary mr-2"></i> Settings
                                        </a>
                                    @endcanany
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger font-weight-bold py-2" style="border-radius: 8px; cursor: pointer;">
                                            <i class="fas fa-power-off text-danger mr-2"></i> Logout Account
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Mobile Hamburger Button -->
                            <button class="navbar-toggler align-self-center border-0 text-white ms-1 d-lg-none" type="button" id="mobileMenuToggler" style="font-size: 20px; outline: none; background: transparent; cursor: pointer; padding: 6px 10px !important;">
                                <i class="fas fa-bars" id="mobileMenuIcon"></i>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Nav Bottom (White Bar) -->
                <div class="nav-bottom">
                    <div class="container-fluid" style="padding: 0 20px;">
                        <ul class="nav page-navigation justify-content-center">
                            @include('admin_panel.layout.partials.navigation_items')
                        </ul>
                    </div>
                </div>
            </nav>
        @endif

        <!-- Notifications Polling Script (Shared) -->
        <script>
            let _notifXhr1 = null;
            let _notifXhr2 = null;
            let _notifTimer = null;

            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    fetchNotifications();
                    _notifTimer = setInterval(fetchNotifications, 90000);
                }, 5000);
            });

            function fetchNotifications() {
                if (typeof $ === 'undefined') return;
                if (_notifXhr1) { try { _notifXhr1.abort(); } catch(e){} _notifXhr1 = null; }
                if (_notifXhr2) { try { _notifXhr2.abort(); } catch(e){} _notifXhr2 = null; }

                _notifXhr1 = $.ajax({
                    url: "{{ route('notifications.fetch') }}",
                    method: 'GET',
                    timeout: 8000,
                    success: function(data) {
                        let notifications = data.notifications || [];
                        let count = data.count || 0;

                        _notifXhr2 = $.ajax({
                            url: "{{ route('customers.reminders') }}",
                            method: 'GET',
                            timeout: 8000,
                            success: function(reminderData) {
                                let reminders = reminderData.reminders || [];
                                let totalCount = count + reminders.length;
                                if (totalCount > 0) {
                                    $('.notification-badge').text(totalCount).show();
                                } else {
                                    $('.notification-badge').hide();
                                }

                                let html = '';
                                reminders.forEach(r => {
                                    html += `
                                    <div class="dropdown-item p-3 notification-item reminder-item" style="white-space: normal; background-color: #fef2f2;">
                                        <div class="d-flex align-items-start">
                                            <div class="me-3 mt-1" style="min-width: 36px;">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width:36px; height:36px; background-color: #fee2e2; color: #ef4444;">
                                                    <i class="fas fa-money-bill-wave" style="font-size:14px;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <h6 class="font-weight-bold text-dark mb-1" style="font-size:14px; line-height:1.2;">Payment Due: ${r.name}</h6>
                                                    <button class="btn btn-xs btn-outline-danger snooze-btn" data-id="${r.id}" title="Snooze for today" style="padding: 2px 5px; font-size: 10px;">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </div>
                                                <p class="text-danger small mb-1" style="font-size:12px; line-height:1.4;">
                                                    Remaining Balance: <b>${r.balance}</b>
                                                </p>
                                                <p class="text-secondary small mb-0" style="font-size:10px; font-weight: 500;">
                                                    <i class="far fa-calendar-alt me-1"></i> Due Date: ${r.date}
                                                </p>
                                            </div>
                                        </div>
                                    </div>`;
                                });

                                if (notifications.length === 0 && reminders.length === 0) {
                                    html = `
                                        <div class="text-center p-5">
                                            <i class="fas fa-bell-slash text-muted mb-2" style="font-size: 24px;"></i>
                                            <p class="text-muted small mb-0">No new notifications</p>
                                        </div>`;
                                } else {
                                    notifications.forEach(n => {
                                        let iconBg = '#e3f2fd'; 
                                        let iconColor = '#2196f3'; 
                                        let iconClass = 'fa-info';
                                        if (n.type === 'sale_return') {
                                            iconBg = '#fff3e0'; 
                                            iconColor = '#ff9800'; 
                                            iconClass = 'fa-undo';
                                        }

                                        html += `
                                        <a class="dropdown-item p-3 notification-item" href="${n.action_url || '#'}" style="white-space: normal;">
                                            <div class="d-flex align-items-start">
                                                <div class="me-3 mt-1" style="min-width: 36px;">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width:36px; height:36px; background-color: ${iconBg}; color: ${iconColor};">
                                                        <i class="fas ${iconClass}" style="font-size:14px;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="font-weight-bold text-dark mb-1" style="font-size:14px; line-height:1.2;">${n.title}</h6>
                                                    <p class="text-muted small mb-1" style="font-size:12px; line-height:1.4; color: #6c757d;">
                                                        ${n.message.substring(0, 60)}${n.message.length > 60 ? '...' : ''}
                                                    </p>
                                                    <p class="text-secondary small mb-0" style="font-size:10px; font-weight: 500;">
                                                        <i class="far fa-clock me-1"></i> ${new Date(n.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>`;
                                    });
                                }
                                $('#notificationList, #mobileNotificationList').html(html);

                                $('.snooze-btn').off('click').on('click', function(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    let id = $(this).data('id');
                                    let row = $(this).closest('.reminder-item');
                                    $.post("{{ url('customers/snooze-reminder') }}/" + id, { _token: "{{ csrf_token() }}" }, function(res) {
                                        if (res.success) {
                                            row.fadeOut(300, function() {
                                                $(this).remove();
                                                let currentCount = parseInt($('.notification-badge').text());
                                                if (currentCount > 1) {
                                                    $('.notification-badge').text(currentCount - 1);
                                                } else {
                                                    $('.notification-badge').hide();
                                                }
                                            });
                                        }
                                    });
                                });
                            }
                        });
                    }
                });
            }
        </script>
        <div class="app-page-body">
            @yield('content')
        </div>

        <footer>
            <div class="footer-area">
                <p>&copy; Copyright 2025. All right reserved.  </p>
            </div>
        </footer>
    </div>
    <!-- Jquery Js -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <!-- bootstrap 4 js -->
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Owl Carousel Js -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!-- Metis Menu Js -->
    <script src="{{ asset('assets/js/metisMenu.min.js') }}"></script>
    <!-- SlimScroll Js -->
    <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}"></script>
    <!-- Slick Nav -->
    <script src="{{ asset('assets/js/jquery.slicknav.min.js') }}"></script>

    @if(request()->is('home') || request()->is('dashboard'))
    <!-- start amchart js -->
    <script src="{{ asset('assets/vendors/am-charts/js/ammap.js') }}"></script>
    <script src="{{ asset('assets/vendors/am-charts/js/worldLow.js') }}"></script>
    <script src="{{ asset('assets/vendors/am-charts/js/continentsLow.js') }}"></script>
    <script src="{{ asset('assets/vendors/am-charts/js/light.js') }}"></script>
    <!-- maps js -->
    <script src="{{ asset('assets/js/am-maps.js') }}"></script>

    <!-- Morris Chart -->
    <script src="{{ asset('assets/vendors/charts/morris-bundle/raphael.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/charts/morris-bundle/morris.js') }}"></script>

    <!-- Chart Js -->
    <script src="{{ asset('assets/vendors/charts/charts-bundle/Chart.bundle.js') }}"></script>

    <!-- C3 Chart -->
    <script src="{{ asset('assets/vendors/charts/c3charts/c3.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/charts/c3charts/d3-5.4.0.min.js') }}"></script>

    <!-- Sparkline Chart -->
    <script src="{{ asset('assets/vendors/charts/sparkline/jquery.sparkline.js') }}"></script>

    <!-- Home Script -->
    <script src="{{ asset('assets/js/home.js') }}"></script>
    @endif

    <!-- Main Js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

     {{-- Select2 JS - Local --}}
    <script src="{{ asset('assets/vendors/select2/js/select2.min.js') }}"></script>

    {{-- SweetAlert2 JS - Local (all.min.js includes CSS+JS bundled) --}}
    <script src="{{ asset('assets/vendors/sweetalert2/js/sweetalert2.all.min.js') }}"></script>

    <!-- Global Delete Function -->
    <script>
        function logoutAndDeleteFunction(button) {
            var url = button.getAttribute('data-url');
            var msg = button.getAttribute('data-msg') || "Are you sure you want to delete this?";
            Swal.fire({
                title: 'Are you sure?',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>

    @yield('js')

    <!-- Global SweetAlert Toast/Popup -->
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
            });
        @endif
    </script>

    {{-- Anti-Ghost Mode: Disconnect BrowserSync to stop cross-tab navigation sync --}}
    <script>
        if (window.___browserSync___) {
            console.log('BrowserSync detected. Disconnecting socket to stop Ghost Mode sync.');
            window.___browserSync___.socket.disconnect();
        }
    </script>

    {{-- ✅ ANTI-FREEZE FIX: Remove stuck Bootstrap modal backdrops & overlays --}}
    <script>
        (function () {
            // Run cleanup on every page load
            function clearStuckOverlays() {
                // Remove stuck Bootstrap modal-backdrop divs
                document.querySelectorAll('.modal-backdrop').forEach(function (el) {
                    el.remove();
                });
                // Remove 'modal-open' class on body that prevents scrolling
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';

                // Remove any stuck open dropdowns
                document.querySelectorAll('.dropdown-menu.show').forEach(function (el) {
                    el.classList.remove('show');
                });
                document.querySelectorAll('.show[data-toggle="dropdown"]').forEach(function (el) {
                    el.classList.remove('show');
                });
            }

            // Run on page load
            clearStuckOverlays();

            // Emergency: Press Escape key to clear all stuck overlays/modals
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    clearStuckOverlays();
                    // Also close any open Bootstrap modals
                    document.querySelectorAll('.modal.show').forEach(function (modal) {
                        $(modal).modal('hide');
                    });
                }
            });

            // Auto-detect freeze: if a click occurs on body/backdrop with no active modal, clear stuck overlays
            document.body.addEventListener('click', function (e) {
                var openModals = document.querySelectorAll('.modal.show');
                if (openModals.length === 0) {
                    if (e.target === document.body || e.target.classList.contains('modal-backdrop')) {
                        clearStuckOverlays();
                    }
                }
            });

            // Run cleanup every 30 seconds as a safety net
            setInterval(function () {
                // Only clean if a backdrop exists but no modal is visible
                var backdrops = document.querySelectorAll('.modal-backdrop');
                var openModals = document.querySelectorAll('.modal.show');
                if (backdrops.length > 0 && openModals.length === 0) {
                    clearStuckOverlays();
                }
            }, 30000);

            // Fix for Navigation links with href="#" causing page jumps and potential layout freezes
            document.querySelectorAll('.nav-link[href="#"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent URL hash and page jump
                });
            });

            // Prevent clicks inside the submenu from bubbling up and instantly closing the menu (Touch/Mobile fix)
            document.querySelectorAll('.submenu').forEach(function(submenu) {
                submenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });
            
            // Failsafe: Remove any rogue overlay class on body immediately
            document.body.classList.remove('modal-open', 'sidebar_collapsed');
        })();
    </script>
    
    {{-- CSS Failsafe to ensure no invisible layer blocks the screen --}}
    <style>
        body.modal-open { padding-right: 0 !important; overflow: auto !important; }
        .modal-backdrop.fade:not(.show) { display: none !important; pointer-events: none; }
        /* FIX: Do NOT disable pointer-events on swal2-container — it blocks button clicks */
        /* Only hide container when truly not visible (swal2-hide means it's animating out) */
        .swal2-container.swal2-hide { pointer-events: none !important; }
        /* Ensure SweetAlert2 is always on top */
        .swal2-container { z-index: 99999 !important; }
    </style>

    {{-- Flatpickr JS --}}
    
    <script src="/assets/js/flatpickr.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('.datepicker-custom', {
                dateFormat: "Y-m-d", // The value submitted to the server
                altInput: true,      // Show a secondary visually formatted input
                altFormat: "d/m/Y",  // Day/Month/Year
                allowInput: true     // Allow typing
            });
        });
    </script>
    {{-- Mobile Native App Navigation & Drawer Handler Script --}}
    <script>
        $(document).ready(function() {
            // ── 1. Native Mobile App Drawer Controller ──
            function openMobileAppDrawer() {
                var drawer = document.getElementById('mobileAppDrawer');
                var backdrop = document.getElementById('mobileAppDrawerBackdrop');
                if (drawer) drawer.style.setProperty('display', 'block', 'important');
                if (backdrop) backdrop.style.setProperty('display', 'block', 'important');
                setTimeout(function() {
                    $('body').addClass('drawer-open');
                }, 10);
            }

            function closeMobileAppDrawer() {
                $('body').removeClass('drawer-open');
                setTimeout(function() {
                    if (!$('body').hasClass('drawer-open')) {
                        var drawer = document.getElementById('mobileAppDrawer');
                        var backdrop = document.getElementById('mobileAppDrawerBackdrop');
                        if (drawer) drawer.style.setProperty('display', 'none', 'important');
                        if (backdrop) backdrop.style.setProperty('display', 'none', 'important');
                    }
                }, 280);
            }

            // Open from Topbar Hamburger or Bottom Bar "Menu" button
            $(document).on('click', '#mobileDrawerOpenBtn, #bottomDrawerTriggerBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openMobileAppDrawer();
            });

            // Close from Close Button or Backdrop Click
            $(document).on('click', '#mobileDrawerCloseBtn, #mobileAppDrawerBackdrop', function(e) {
                e.preventDefault();
                closeMobileAppDrawer();
            });

            // Drawer Accordion Submenu Toggle
            $(document).on('click', '.drawer-accordion-toggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var $item = $(this).closest('.app-drawer-item');
                // Close other open accordions for clean single-accordion mobile view
                $('.app-drawer-item').not($item).removeClass('submenu-open');
                $item.toggleClass('submenu-open');
            });

            // Close drawer when any sublink is clicked
            $(document).on('click', '.app-drawer-sublink, .app-drawer-link:not(.drawer-accordion-toggle), .app-drawer-quick-btn', function() {
                closeMobileAppDrawer();
            });

            // Close drawer on Escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMobileAppDrawer();
                }
            });
        });
    </script>
    @include('admin_panel.partials.pcode_modal')
    @include('admin_panel.partials.price_approval_modal')
    @stack('scripts')
</body>

</html>
