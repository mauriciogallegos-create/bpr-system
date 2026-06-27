<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', config('app.name', 'BPR System')); ?></title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-5@1/bootstrap-5.min.css" rel="stylesheet">

    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        :root {
            --bpr-primary: #4e73df;
            --bpr-primary-dark: #2e59d9;
            --bpr-secondary: #858796;
            --bpr-success: #1cc88a;
            --bpr-info: #36b9cc;
            --bpr-warning: #f6c23e;
            --bpr-danger: #e74a3b;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 0px;
            --navbar-height: 60px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fc;
            overflow-x: clip;
        }

        [data-bs-theme="dark"] body {
            background-color: #1a1d23;
        }

        
        .bpr-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--bpr-primary) 0%, #224abe 100%);
            color: #fff;
            z-index: 1030;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .bpr-sidebar {
            background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%);
        }

        .bpr-sidebar-brand {
            height: var(--navbar-height);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .bpr-sidebar-brand a {
            color: #fff;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .bpr-sidebar-brand .brand-icon {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .bpr-sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            margin: 0.25rem 1rem;
        }

        .bpr-sidebar-heading {
            padding: 0.5rem 1rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgba(255, 255, 255, 0.4);
        }

        .bpr-sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem 0;
        }

        .bpr-sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .bpr-sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
        }

        .nav-item-bpr {
            position: relative;
        }

        .nav-link-bpr {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-link-bpr:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link-bpr.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border-left-color: #fff;
        }

        .nav-link-bpr .bi {
            font-size: 1rem;
            width: 1.25rem;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-link-bpr .submenu-arrow {
            margin-left: auto;
            transition: transform 0.3s;
        }

        .nav-link-bpr .submenu-arrow.open {
            transform: rotate(90deg);
        }

        .nav-link-bpr .badge-bpr {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            font-size: 0.7rem;
            padding: 0.15rem 0.5rem;
            border-radius: 10px;
        }

        .submenu-bpr {
            background: rgba(0, 0, 0, 0.15);
            list-style: none;
            padding: 0;
            margin: 0;
        }

        [data-bs-theme="dark"] .submenu-bpr {
            background: rgba(0, 0, 0, 0.25);
        }

        .submenu-bpr .nav-link-bpr {
            padding-left: 3.25rem;
            font-size: 0.825rem;
        }

        
        .bpr-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease-in-out;
        }

        
        .bpr-navbar {
            position: sticky;
            top: 0;
            height: var(--navbar-height);
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
            z-index: 1020;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }

        [data-bs-theme="dark"] .bpr-navbar {
            background: #2d3748;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.2);
        }

        .bpr-navbar .navbar-brand-mobile {
            display: none;
            color: var(--bpr-primary);
            font-weight: 700;
            text-decoration: none;
        }

        [data-bs-theme="dark"] .bpr-navbar .navbar-brand-mobile {
            color: #fff;
        }

        .bpr-navbar .sidebar-toggle {
            background: none;
            border: none;
            color: var(--bpr-secondary);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
        }

        [data-bs-theme="dark"] .bpr-navbar .sidebar-toggle {
            color: #cbd5e0;
        }

        .bpr-navbar .sidebar-toggle:hover {
            color: var(--bpr-primary);
        }

        .bpr-navbar .navbar-search {
            flex: 1;
            max-width: 400px;
            margin: 0 1.5rem;
        }

        .bpr-navbar .navbar-search .input-group {
            background: #f8f9fc;
            border-radius: 0.375rem;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .bpr-navbar .navbar-search .input-group {
            background: #4a5568;
        }

        .bpr-navbar .navbar-search .form-control {
            border: none;
            background: transparent;
            font-size: 0.85rem;
            padding: 0.4rem 0.75rem;
        }

        .bpr-navbar .navbar-search .form-control:focus {
            box-shadow: none;
        }

        .bpr-navbar .navbar-search .btn {
            border: none;
            background: transparent;
            color: var(--bpr-secondary);
        }

        .bpr-navbar .navbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: auto;
        }

        .bpr-navbar .navbar-actions .btn-icon {
            background: none;
            border: none;
            color: var(--bpr-secondary);
            font-size: 1.15rem;
            padding: 0.35rem;
            position: relative;
            cursor: pointer;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        [data-bs-theme="dark"] .bpr-navbar .navbar-actions .btn-icon {
            color: #cbd5e0;
        }

        .bpr-navbar .navbar-actions .btn-icon:hover {
            background: #f0f0f0;
        }

        [data-bs-theme="dark"] .bpr-navbar .navbar-actions .btn-icon:hover {
            background: #4a5568;
        }

        .bpr-navbar .navbar-actions .btn-icon .badge-dot {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 8px;
            height: 8px;
            background: var(--bpr-danger);
            border-radius: 50%;
            border: 2px solid #fff;
        }

        [data-bs-theme="dark"] .bpr-navbar .navbar-actions .btn-icon .badge-dot {
            border-color: #2d3748;
        }

        .bpr-navbar .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.5rem;
            background: none;
            border: none;
            color: var(--bpr-secondary);
            cursor: pointer;
            border-radius: 0.375rem;
            text-decoration: none;
            min-height: 44px;
        }

        [data-bs-theme="dark"] .bpr-navbar .user-dropdown .dropdown-toggle {
            color: #cbd5e0;
        }

        .bpr-navbar .user-dropdown .dropdown-toggle:hover {
            background: #f0f0f0;
        }

        [data-bs-theme="dark"] .bpr-navbar .user-dropdown .dropdown-toggle:hover {
            background: #4a5568;
        }

        .bpr-navbar .user-dropdown .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--bpr-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .bpr-navbar .user-dropdown .user-name {
            font-size: 0.875rem;
            font-weight: 500;
        }

        
        .bpr-main {
            padding: 1.5rem;
            min-height: calc(100vh - var(--navbar-height));
        }

        .bpr-page-header {
            margin-bottom: 1.5rem;
        }

        .bpr-page-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        [data-bs-theme="dark"] .bpr-page-header h1 {
            color: #e2e8f0;
        }

        .bpr-page-header .breadcrumb {
            margin: 0;
            font-size: 0.85rem;
        }

        
        .bpr-footer {
            text-align: center;
            padding: 1rem;
            font-size: 0.8rem;
            color: var(--bpr-secondary);
            border-top: 1px solid #e3e6f0;
            margin-top: auto;
        }

        [data-bs-theme="dark"] .bpr-footer {
            border-top-color: #2d3748;
            color: #a0aec0;
        }

        
        .bpr-sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1025;
        }

        .bpr-sidebar-overlay.show {
            display: block;
        }

        
        @media (min-width: 576px) and (max-width: 767.98px) {
            .card-body .row.g-3 > [class*="col-md-"]:not(.col-md-12),
            .card-body .row.g-2 > [class*="col-md-"]:not(.col-md-12) {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        
        @media (max-width: 991.98px) {
            .bpr-sidebar {
                transform: translateX(-100%);
            }

            .bpr-sidebar.show {
                transform: translateX(0);
            }

            .bpr-wrapper {
                margin-left: 0 !important;
            }

            .bpr-navbar .navbar-brand-mobile {
                display: flex;
                align-items: center;
            }

            .nav-link-bpr {
                min-height: 44px;
            }

            .dropdown-item {
                min-height: 44px;
                display: flex;
                align-items: center;
            }
        }

        @media (max-width: 575.98px) {
            .bpr-main { padding: 1rem; }
            .bpr-navbar { padding: 0 0.75rem; }
            .kpi-card .kpi-value { font-size: 1.2rem; }
            .bpr-page-header h1 { font-size: 1.2rem; }
            .btn-sm { padding: 0.3rem 0.5rem; font-size: 0.75rem; }
            .table td, .table th { padding: 0.4rem 0.5rem; white-space: nowrap; }
            .card-body { padding: 0.75rem; }
            table.dataTable { font-size: 0.8rem; }
            div.dataTables_wrapper div.dataTables_filter input { width: 120px !important; }
            .bpr-page-header .d-flex { flex-direction: column; align-items: stretch !important; }
            .bpr-page-header .d-flex .btn { width: 100%; }
        }

        .mobile-search-toggle {
            display: none;
        }

        @media (max-width: 767.98px) {
            .mobile-search-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                background: none;
                border: none;
                color: var(--bpr-secondary);
                font-size: 1.25rem;
                padding: 0.35rem;
                cursor: pointer;
                width: 44px;
                height: 44px;
            }

            .navbar-search.expanded {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                max-width: 100%;
                margin: 0;
                z-index: 1040;
                background: #fff;
                padding: 0.5rem 0.75rem;
                display: flex !important;
                align-items: center;
                gap: 0.5rem;
            }

            .navbar-search.expanded .input-group {
                flex: 1;
            }

            .navbar-search.expanded .search-close-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                background: none;
                border: none;
                color: var(--bpr-secondary);
                font-size: 1.25rem;
                cursor: pointer;
                width: 44px;
                height: 44px;
                flex-shrink: 0;
                border-radius: 50%;
                transition: background 0.2s;
            }

            .navbar-search.expanded .search-close-btn:hover {
                background: #f0f0f0;
            }

            [data-bs-theme="dark"] .navbar-search.expanded .search-close-btn:hover {
                background: #4a5568;
            }

            [data-bs-theme="dark"] .navbar-search.expanded {
                background: #2d3748;
            }
        }

        @media (min-width: 768px) {
            .search-close-btn {
                display: none !important;
            }
        }

        
        .text-bpr-primary { color: var(--bpr-primary) !important; }
        .bg-bpr-primary { background-color: var(--bpr-primary) !important; }
        .btn-bpr-primary {
            background-color: var(--bpr-primary);
            border-color: var(--bpr-primary);
            color: #fff;
        }
        .btn-bpr-primary:hover {
            background-color: var(--bpr-primary-dark);
            border-color: var(--bpr-primary-dark);
            color: #fff;
        }

        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
        }

        [data-bs-theme="dark"] .card {
            background-color: #2d3748;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
        }

        [data-bs-theme="dark"] .card-header {
            background: #2d3748;
            border-bottom-color: #4a5568;
            color: #e2e8f0;
        }

        
        .kpi-card {
            border-left: 4px solid var(--bpr-primary);
            transition: transform 0.2s;
            cursor: default;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
        }

        .kpi-card .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .kpi-card .kpi-value {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .kpi-card .kpi-label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--bpr-secondary);
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .kpi-card .kpi-percentage {
            font-size: 0.8rem;
        }

        [data-bs-theme="dark"] .kpi-card .kpi-label {
            color: #a0aec0;
        }

        .kpi-card.border-left-primary { border-left-color: var(--bpr-primary); }
        .kpi-card.border-left-success { border-left-color: var(--bpr-success); }
        .kpi-card.border-left-info { border-left-color: var(--bpr-info); }
        .kpi-card.border-left-warning { border-left-color: var(--bpr-warning); }
        .kpi-card.border-left-danger { border-left-color: var(--bpr-danger); }

        .kpi-card .kpi-icon.bg-soft-primary { background: rgba(78, 115, 223, 0.15); color: var(--bpr-primary); }
        .kpi-card .kpi-icon.bg-soft-success { background: rgba(28, 200, 138, 0.15); color: var(--bpr-success); }
        .kpi-card .kpi-icon.bg-soft-info { background: rgba(54, 185, 204, 0.15); color: var(--bpr-info); }
        .kpi-card .kpi-icon.bg-soft-warning { background: rgba(246, 194, 62, 0.15); color: var(--bpr-warning); }
        .kpi-card .kpi-icon.bg-soft-danger { background: rgba(231, 74, 59, 0.15); color: var(--bpr-danger); }

        
        .dataTables_wrapper .dataTables_length select {
            min-width: 60px;
        }

        [data-bs-theme="dark"] table.dataTable {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] table.dataTable thead th {
            background: #4a5568;
            border-bottom-color: #4a5568;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] table.dataTable tbody tr {
            background: #2d3748;
        }

        [data-bs-theme="dark"] table.dataTable tbody tr:hover {
            background: #4a5568;
        }

        [data-bs-theme="dark"] table.dataTable.no-footer {
            border-bottom-color: #4a5568;
        }

        [data-bs-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #e2e8f0 !important;
        }

        
        .skeleton {
            background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 4px;
        }

        [data-bs-theme="dark"] .skeleton {
            background: linear-gradient(90deg, #4a5568 25%, #5a6578 50%, #4a5568 75%);
            background-size: 200% 100%;
        }

        .skeleton-chart {
            width: 100%;
            height: 280px;
        }

        .skeleton-text {
            height: 1rem;
            margin-bottom: 0.5rem;
            width: 80%;
        }

        .skeleton-text-sm {
            height: 0.75rem;
            width: 50%;
        }

        .skeleton-kpi {
            height: 80px;
        }

        .skeleton-table-row {
            height: 48px;
            margin-bottom: 2px;
            width: 100%;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        
        .text-truncate-ellipsis {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card-body {
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .bpr-sidebar .nav-link-bpr span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
            min-width: 0;
        }

        .dropdown-menu .dropdown-item {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .navbar-search .form-control {
            min-width: 0;
        }

        .table-responsive,
        div.dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .kpi-card .kpi-value {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card-header {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .bpr-page-header h1 {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        .bpr-page-header .d-flex {
            min-width: 0;
        }

        .bpr-page-header .d-flex > div:first-child {
            min-width: 0;
            flex: 1;
        }

        .bpr-navbar .navbar-actions {
            flex-shrink: 0;
        }

        
        .card-body .table td,
        .card-body .table th,
        .card .table td,
        .card .table th,
        .card-body table.dataTable td,
        .card-body table.dataTable th {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        
        .card-body .table:not(.table-borderless) td:last-child,
        .card-body .table:not(.table-borderless) th:last-child,
        .card-body table.dataTable:not(.table-borderless) td:last-child,
        .card-body table.dataTable:not(.table-borderless) th:last-child {
            white-space: nowrap !important;
            width: 1%;
        }

        
        .card-body .table-borderless th:first-child {
            width: 35%;
            white-space: nowrap !important;
        }

        
        table.dataTable > tbody > tr.child ul.dtr-details > li {
            white-space: normal;
            word-break: break-word;
        }

        
        div.dataTables_wrapper div.dataTables_info {
            white-space: normal;
            word-break: break-word;
        }

        
        .card {
            min-width: 0;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <div class="bpr-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    
    <aside class="bpr-sidebar" id="sidebar">
        <div class="bpr-sidebar-brand">
            <a href="<?php echo e(route('dashboard')); ?>">
                <span class="brand-icon">
                    <i class="bi bi-person-badge"></i>
                </span>
                <span>BPR System</span>
            </a>
        </div>

        <nav class="bpr-sidebar-nav">
            <?php
                $currentRoute = request()->route() ? request()->route()->getName() : '';
                $currentPath = request()->path();

                function routeOrUrl($name, $default = '#') {
                    return Route::has($name) ? route($name) : $default;
                }

                $menuGroups = [
                    [
                        'heading' => '',
                        'items' => [
                            ['icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard'],
                        ],
                    ],
                    [
                        'heading' => 'Employees',
                        'items' => [
                            ['icon' => 'bi-people', 'label' => 'Employees', 'route' => 'employees.index', 'active' => 'employees*', 'submenu' => [
                                ['label' => 'All Employees', 'route' => 'employees.index', 'active' => 'employees.index'],
                                ['label' => 'Documents', 'route' => 'employee-documents.index', 'active' => 'employee-documents*'],
                            ]],
                        ],
                    ],
                    [
                        'heading' => 'Organization',
                        'items' => [
                            ['icon' => 'bi-building', 'label' => 'Departments', 'route' => 'departments.index', 'active' => 'departments*'],
                            ['icon' => 'bi-briefcase', 'label' => 'Positions', 'route' => 'positions.index', 'active' => 'positions*'],
                            ['icon' => 'bi-geo-alt', 'label' => 'Branches', 'route' => 'branches.index', 'active' => 'branches*'],
                        ],
                    ],
                    [
                        'heading' => 'Time Management',
                        'items' => [
                            ['icon' => 'bi-clock', 'label' => 'Shifts', 'route' => 'shifts.index', 'active' => 'shifts*'],
                            ['icon' => 'bi-calendar-week', 'label' => 'Schedules', 'route' => 'schedules.index', 'active' => 'schedules*'],
                            ['icon' => 'bi-calendar-check', 'label' => 'Attendance', 'route' => 'attendances.index', 'active' => 'attendances*'],
                        ],
                    ],
                    [
                        'heading' => 'Leave Management',
                        'items' => [
                            ['icon' => 'bi-tag', 'label' => 'Leave Types', 'route' => 'leave-types.index', 'active' => 'leave-types*'],
                            ['icon' => 'bi-file-earmark-text', 'label' => 'Leaves', 'route' => 'leaves.index', 'active' => 'leaves*'],
                            ['icon' => 'bi-suitcase-lg', 'label' => 'Vacations', 'route' => 'vacations.index', 'active' => 'vacations*'],
                        ],
                    ],
                    [
                        'heading' => 'Training',
                        'items' => [
                            ['icon' => 'bi-book', 'label' => 'Trainings', 'route' => 'trainings.index', 'active' => 'trainings*'],
                        ],
                    ],
                    [
                        'heading' => 'Evaluation',
                        'items' => [
                            ['icon' => 'bi-clipboard-data', 'label' => 'Criteria', 'route' => 'evaluation-criteria.index', 'active' => 'evaluation-criteria*'],
                            ['icon' => 'bi-star-half', 'label' => 'Evaluations', 'route' => 'evaluations.index', 'active' => 'evaluations*'],
                        ],
                    ],
                    [
                        'heading' => '',
                        'items' => [
                            ['icon' => 'bi-bar-chart-line', 'label' => 'Reports', 'route' => 'reports.index', 'active' => 'reports*'],
                        ],
                    ],
                    [
                        'heading' => 'Administration',
                        'items' => [
                            ['icon' => 'bi-people-fill', 'label' => 'Users', 'route' => 'users.index', 'active' => 'users*'],
                            ['icon' => 'bi-shield-lock', 'label' => 'Roles', 'route' => 'roles.index', 'active' => 'roles*'],
                            ['icon' => 'bi-gear', 'label' => 'Settings', 'route' => 'settings.index', 'active' => 'settings*'],
                            ['icon' => 'bi-journal-text', 'label' => 'Audit Logs', 'route' => 'audit-logs.index', 'active' => 'audit-logs*'],
                        ],
                    ],
                ];

                function isActive($itemActive, $currentRoute, $currentPath) {
                    if ($currentRoute === $itemActive) return true;
                    if (str_contains($itemActive, '*')) {
                        $pattern = str_replace('*', '', $itemActive);
                        return str_starts_with($currentRoute, $pattern) || str_starts_with($currentPath, $pattern);
                    }
                    return false;
                }

                function hasActiveSubmenu($submenu, $currentRoute, $currentPath) {
                    if (empty($submenu)) return false;
                    foreach ($submenu as $sub) {
                        if (isActive($sub['active'], $currentRoute, $currentPath)) return true;
                    }
                    return false;
                }
            ?>

            <?php $__currentLoopData = $menuGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($group['heading']): ?>
                    <div class="bpr-sidebar-heading"><?php echo e(__($group['heading'])); ?></div>
                <?php endif; ?>

                <ul class="list-unstyled mb-0">
                    <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isItemActive = isActive($item['active'], $currentRoute, $currentPath);
                            $hasSubmenu = !empty($item['submenu']);
                            $submenuActive = $hasSubmenu && hasActiveSubmenu($item['submenu'], $currentRoute, $currentPath);
                        ?>

                        <li class="nav-item-bpr">
                            <?php if($hasSubmenu): ?>
                                <a href="#<?php echo e(\Illuminate\Support\Str::slug($item['label'])); ?>Submenu"
                                   class="nav-link-bpr <?php echo e(($isItemActive || $submenuActive) ? 'active' : ''); ?>"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="<?php echo e($submenuActive ? 'true' : 'false'); ?>">
                                    <i class="bi <?php echo e($item['icon']); ?>"></i>
                                    <span><?php echo e(__($item['label'])); ?></span>
                                    <i class="bi bi-chevron-right submenu-arrow <?php echo e($submenuActive ? 'open' : ''); ?>"></i>
                                </a>
                                <div class="collapse submenu-bpr <?php echo e($submenuActive ? 'show' : ''); ?>"
                                     id="<?php echo e(\Illuminate\Support\Str::slug($item['label'])); ?>Submenu">
                                    <ul class="list-unstyled mb-0">
                                        <?php $__currentLoopData = $item['submenu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $isSubActive = isActive($sub['active'], $currentRoute, $currentPath); ?>
                                            <li>
                                                <a href="<?php echo e(routeOrUrl($sub['route'])); ?>"
                                                   class="nav-link-bpr <?php echo e($isSubActive ? 'active' : ''); ?>">
                                                    <?php echo e(__($sub['label'])); ?>

                                                </a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <a href="<?php echo e(routeOrUrl($item['route'])); ?>"
                                   class="nav-link-bpr <?php echo e($isItemActive ? 'active' : ''); ?>">
                                    <i class="bi <?php echo e($item['icon']); ?>"></i>
                                    <span><?php echo e(__($item['label'])); ?></span>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <?php if(!$loop->last && !$group['heading']): ?>
                    <hr class="bpr-sidebar-divider">
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="p-3 border-top border-white border-opacity-10" style="flex-shrink:0;">
            <div class="d-flex align-items-center gap-2 text-white-50" style="font-size:0.75rem;">
                <i class="bi bi-shield-check"></i>
                <span><?php echo e(__('BPR v1.0')); ?></span>
            </div>
        </div>
    </aside>

    
    <div class="bpr-wrapper" id="wrapper">
        
        <nav class="bpr-navbar">
            <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()" title="<?php echo e(__('Toggle Sidebar')); ?>">
                <i class="bi bi-list"></i>
            </button>
            <button class="sidebar-toggle d-none d-lg-flex" onclick="toggleSidebarDesktop()" title="<?php echo e(__('Toggle Sidebar')); ?>">
                <i class="bi bi-text-indent-left"></i>
            </button>

            <a href="<?php echo e(route('dashboard')); ?>" class="navbar-brand-mobile ms-2">
                BPR
            </a>

            <button class="mobile-search-toggle d-md-none" onclick="toggleMobileSearch()" title="Search">
                <i class="bi bi-search"></i>
            </button>

            <div class="navbar-search d-none d-md-block" id="mobileSearch">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="<?php echo e(__('Search employees, reports...')); ?>" aria-label="Search" id="globalSearch">
                    <button class="btn" type="button"><i class="bi bi-search"></i></button>
                </div>
                <button class="search-close-btn d-md-none" onclick="closeMobileSearch()" title="<?php echo e(__('Close search')); ?>" type="button">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="navbar-actions">
                <div class="dropdown">
                    <button class="btn-icon" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo e(__('Language')); ?>">
                        <i class="bi bi-globe2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('lang.switch', 'es')); ?>">
                                <span class="me-2">🇪🇸</span> <?php echo e(__('Español')); ?>

                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('lang.switch', 'en')); ?>">
                                <span class="me-2">🇺🇸</span> <?php echo e(__('English')); ?>

                            </a>
                        </li>
                    </ul>
                </div>

                <button class="btn-icon" onclick="toggleDarkMode()" title="<?php echo e(__('Toggle Dark Mode')); ?>">
                    <i class="bi bi-moon-stars" id="darkModeIcon"></i>
                </button>

                <button class="btn-icon position-relative" title="<?php echo e(__('Notifications')); ?>">
                    <i class="bi bi-bell"></i>
                    <span class="badge-dot"></span>
                </button>

                <div class="dropdown user-dropdown">
                    <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar">
                            <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                        </span>
                        <span class="user-name d-none d-md-inline"><?php echo e(Auth::user()->name); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">
                                <i class="bi bi-person me-2"></i><?php echo e(__('Profile')); ?>

                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i><?php echo e(__('Log Out')); ?>

                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        
        <main class="bpr-main">
            <?php if(isset($header)): ?>
                <div class="bpr-page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h1><?php echo e($header); ?></h1>
                            <?php if(isset($breadcrumbs)): ?>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="breadcrumb-item <?php echo e($loop->last ? 'active' : ''); ?>">
                                                <?php if($loop->last): ?>
                                                    <?php echo e($crumb['label']); ?>

                                                <?php else: ?>
                                                    <a href="<?php echo e($crumb['url']); ?>"><?php echo e($crumb['label']); ?></a>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ol>
                                </nav>
                            <?php endif; ?>
                        </div>
                        <?php if(isset($headerActions)): ?>
                            <div><?php echo e($headerActions); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

            <?php echo e($slot ?? ''); ?>

        </main>

        <footer class="bpr-footer">
            &copy; <?php echo e(date('Y')); ?> BPR System. <?php echo e(__('All rights reserved.')); ?>

        </footer>
    </div>

    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

    
    <script>
        if ($.fn && $.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
                responsive: true,
                language: {
                    emptyTable: '<?php echo e(__("No data available.")); ?>',
                    zeroRecords: '<?php echo e(__("No matching records found.")); ?>',
                    search: '<i class="bi bi-search me-1"></i>',
                    searchPlaceholder: '<?php echo e(__("Search...")); ?>',
                    lengthMenu: '<?php echo e(__("_MENU_ per page")); ?>',
                    info: '<?php echo e(__("Showing _START_ to _END_ of _TOTAL_")); ?>',
                    infoEmpty: '<?php echo e(__("No entries")); ?>',
                    infoFiltered: '<?php echo e(__("(filtered from _MAX_)")); ?>',
                    paginate: {
                        first: '<i class="bi bi-chevron-double-left"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>',
                        next: '<i class="bi bi-chevron-right"></i>',
                        last: '<i class="bi bi-chevron-double-right"></i>',
                    }
                },
                dom: '<"row g-3 mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row g-3 mt-2"<"col-md-6"i><"col-md-6"p>>',
                pageLength: 25,
            });
        }
    </script>

    <script>
        // Dark Mode
        function toggleDarkMode() {
            const html = document.documentElement;
            const current = html.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('bpr-theme', next);
            updateDarkModeIcon(next);
        }

        function updateDarkModeIcon(theme) {
            const icon = document.getElementById('darkModeIcon');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
            }
        }

        // Initialize theme from localStorage
        (function() {
            const saved = localStorage.getItem('bpr-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
            updateDarkModeIcon(saved);
        })();

        // Sidebar toggle (mobile)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Sidebar toggle (desktop)
        function toggleSidebarDesktop() {
            const sidebar = document.getElementById('sidebar');
            const wrapper = document.getElementById('wrapper');
            const isCollapsed = sidebar.style.width === '0px' || sidebar.style.width === '';

            if (isCollapsed) {
                sidebar.style.width = 'var(--sidebar-width)';
                wrapper.style.marginLeft = 'var(--sidebar-width)';
            } else {
                sidebar.style.width = '0px';
                wrapper.style.marginLeft = '0px';
            }
        }

        // Close sidebar on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    document.getElementById('sidebarOverlay').classList.remove('show');
                }
            }
        });

        // Mobile search toggle
        function toggleMobileSearch() {
            const search = document.getElementById('mobileSearch');
            search.classList.remove('d-none');
            search.classList.add('d-flex', 'expanded');
            setTimeout(function() {
                search.querySelector('input').focus();
            }, 100);
        }

        function closeMobileSearch() {
            const search = document.getElementById('mobileSearch');
            search.classList.add('d-none');
            search.classList.remove('d-flex', 'expanded');
        }

        document.addEventListener('click', function(e) {
            const search = document.getElementById('mobileSearch');
            if (!search || search.classList.contains('d-none')) return;
            if (window.innerWidth >= 768) return;
            if (!search.contains(e.target) && !e.target.closest('.mobile-search-toggle')) {
                closeMobileSearch();
            }
        });

        // Sidebar swipe to close on mobile
        var touchStartX = 0;
        document.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
        });
        document.addEventListener('touchmove', function(e) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar.classList.contains('show')) return;
            var touchEndX = e.touches[0].clientX;
            var diff = touchStartX - touchEndX;
            if (diff > 80) {
                toggleSidebar();
            }
        });

        // Make sidebar links close sidebar on mobile
        document.querySelectorAll('.nav-link-bpr').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992 && !this.getAttribute('data-bs-toggle')) {
                    document.getElementById('sidebar').classList.remove('show');
                    document.getElementById('sidebarOverlay').classList.remove('show');
                }
            });
        });

        // Global search redirect
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                e.preventDefault();
                var searchInput = document.getElementById('globalSearch');
                if (searchInput) searchInput.focus();
            }
        });

        // Auto-close alerts
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            setTimeout(function() {
                if (alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });

        // Global SweetAlert2 default
        if (typeof Swal !== 'undefined') {
            Swal.DismissReason.timer = 5000;
        }

        // Toast helper
        function showToast(icon, title, timer) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: icon,
                    title: title,
                    showConfirmButton: false,
                    timer: timer || 3000,
                    timerProgressBar: true,
                });
            }
        }

        // Confirm dialog helper
        function confirmDialog(title, text, confirmCallback) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: title || '<?php echo e(__("Are you sure?")); ?>',
                    text: text || '<?php echo e(__("This action cannot be undone.")); ?>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e74a3b',
                    confirmButtonText: '<?php echo e(__("Yes, proceed")); ?>',
                    cancelButtonText: '<?php echo e(__("Cancel")); ?>',
                }).then(function(result) {
                    if (result.isConfirmed && confirmCallback) {
                        confirmCallback();
                    }
                });
            }
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>