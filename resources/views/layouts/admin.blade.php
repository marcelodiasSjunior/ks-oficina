@php
    use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - KS Oficina')</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Michroma&family=Prompt:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --verde-escuro: #2E6B49;
            --branco: #FFFFFF;
            --cinza: #666666;
            --cinza-claro: #f5f5f5;
            --topbar-offset: 72px;
            --font-body: 'Prompt', sans-serif;
            --font-brand: 'Michroma', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--cinza-claro);
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: hidden;
            width: 100%;
            font-size: 14px;
            line-height: 1.45;
        }

        img,
        svg,
        video {
            max-width: 100%;
            height: auto;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #25573b 0%, #2E6B49 45%, #214a34 100%);
            color: var(--branco);
            padding: 18px 14px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1100;
            transition: transform 0.3s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 10px 0 28px rgba(0, 0, 0, 0.2);
        }

        .sidebar-header {
            padding: 4px 12px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 14px;
        }

        .sidebar-header h2 {
            font-family: var(--font-brand);
            color: var(--branco);
            font-size: 19px;
            letter-spacing: 0.08em;
            margin-bottom: 4px;
        }

        .sidebar-header p {
            font-family: var(--font-body);
            font-size: 12px;
            opacity: 0.8;
        }

        .sidebar-menu-label {
            display: block;
            padding: 0 12px;
            margin: 14px 0 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.62);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 6px;
        }

        .sidebar-menu a {
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            color: var(--branco);
            text-decoration: none;
            border-radius: 10px;
            border: 1px solid transparent;
            transition: all 0.25s ease;
        }

        .sidebar-menu .sidebar-logout-form {
            margin: 0;
        }

        .sidebar-menu .sidebar-logout-btn {
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 500;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            color: var(--branco);
            border-radius: 10px;
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
            transition: all 0.25s ease;
            text-align: left;
        }

        .sidebar-menu .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            font-size: 16px;
        }

        .sidebar-menu .nav-text {
            flex: 1;
            line-height: 1.2;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active,
        .sidebar-menu .sidebar-logout-btn:hover {
            background: rgba(255, 255, 255, 0.13);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateX(2px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.12));
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
            font-weight: 600;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: var(--topbar-offset);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .topbar {
            background-color: var(--branco);
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            min-height: 72px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 5000;
            isolation: isolate;
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .topbar-left strong {
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid #ddd;
            color: var(--verde-escuro);
            border-radius: 6px;
            width: 36px;
            height: 36px;
            cursor: pointer;
            font-size: 24px;
            line-height: 1;
        }

        .mobile-menu-toggle.is-active {
            background-color: var(--verde-escuro);
            color: var(--branco);
            border-color: var(--verde-escuro);
        }

        .content {
            padding: 30px;
            flex: 1;
            width: 100%;
            position: relative;
            z-index: 1;
            min-height: 0;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header-split {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-family: var(--font-body);
            font-weight: 700;
            color: var(--verde-escuro);
            font-size: 28px;
            line-height: 1.2;
        }

        /* Cards */
        .card {
            background-color: var(--branco);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cinza-claro);
        }

        .card-header h2 {
            font-family: var(--font-body);
            font-size: 20px;
            font-weight: 600;
            color: var(--verde-escuro);
        }

        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .table th {
            background-color: var(--cinza-claro);
            font-weight: 600;
            font-size: 13px;
            color: var(--verde-escuro);
        }

        .table tr:hover {
            background-color: #f9f9f9;
        }

        /* Buttons */
        .btn {
            font-family: var(--font-body);
            font-size: 14px;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: opacity 0.3s;
        }

        .btn:hover {
            opacity: 1;
        }

        .btn-primary {
            background-color: #2ecf4f;
            color: var(--branco);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #2ecf4f;
            color: var(--branco);
        }

        .btn-success {
            background-color: #28a745;
            color: var(--branco);
        }

        .btn-warning {
            background-color: #ffc107;
            color: #333;
        }

        .btn-danger {
            background-color: #dc3545;
            color: var(--branco);
        }

        .btn-secondary,
        .btn-outline-secondary {
            background-color: #6c757d;
            color: var(--branco);
        }

        .btn-outline-secondary {
            border: 1px solid #6c757d;
        }

        .btn-outline-danger {
            background-color: transparent;
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-outline-danger:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            background-color: transparent;
            color: #dc3545;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            gap: 5px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-group form {
            margin: 0;
        }

        .btn-group .btn-sm {
            min-width: 78px;
            text-align: center;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--verde-escuro);
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--verde-escuro);
        }

        .form-select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fff;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--verde-escuro);
        }

        .form-text {
            font-size: 12px;
            color: #777;
            margin-top: 6px;
        }

        .form-grid {
            display: grid;
            gap: 20px;
        }

        .form-grid.cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-grid.cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .form-grid.cols-2-1 {
            grid-template-columns: 2fr 1fr;
        }

        .form-grid.cols-2-1-1 {
            grid-template-columns: 2fr 1fr 1fr;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .form-check-inline-group {
            display: flex;
            gap: 30px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-group {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        .input-group .form-control {
            flex: 1;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            min-width: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 12px;
        }

        .item-row .remove-item {
            flex-shrink: 0;
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge.bg-success,
        .badge.bg-danger,
        .badge.bg-primary,
        .badge.bg-secondary,
        .badge.bg-info {
            color: #fff;
        }

        .badge.bg-success { background-color: #28a745; }
        .badge.bg-danger { background-color: #dc3545; }
        .badge.bg-primary { background-color: #2ecf4f; }
        .badge.bg-secondary { background-color: #6c757d; }
        .badge.bg-info { background-color: #0d6efd; }
        .badge.bg-light { background-color: #ececec; color: #555; }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 5px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: var(--verde-escuro);
            border-radius: 4px;
        }

        .pagination a:hover {
            background-color: var(--cinza-claro);
        }

        .pagination .active {
            background-color: var(--verde-escuro);
            color: white;
        }

        /* Utility classes used in admin CRUDs */
        .container-fluid { width: 100%; }
        .card-body { padding: 20px; }
        .table-responsive { overflow-x: auto; }
        
        .crud-card {
            border: 1px solid rgba(46, 107, 73, 0.12);
            box-shadow: 0 10px 24px rgba(46, 107, 73, 0.08);
            border-radius: 12px;
        }
        
        .crud-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
        }
        
        .crud-table-wrap .table {
            min-width: 760px;
        }
        
        .crud-empty {
            text-align: center;
            padding: 34px 14px;
            color: #999;
        }

        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .justify-content-end { justify-content: flex-end; }
        .align-items-center { align-items: center; }
        .d-inline { display: inline; }
        .me-2 { margin-right: 8px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mb-4 { margin-bottom: 24px; }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 16px; }
        .mt-4 { margin-top: 24px; }
        .text-muted { color: #777; }
        .small { font-size: 12px; }
        .bg-light { background-color: #f3f3f3; }
        .rounded { border-radius: 8px; }
        .p-2 { padding: 8px; }
        .p-3 { padding: 16px; }
        .border { border: 1px solid #e2e2e2; }

        .row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        .col-md-8,
        .col-md-4 {
            width: 100%;
        }

        @media (max-width: 1024px) {
            :root {
                --topbar-offset: 108px;
            }

            .sidebar {
                width: min(82vw, 320px);
                top: var(--topbar-offset);
                height: calc(100vh - var(--topbar-offset));
                transform: translateX(-110%);
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.18);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                padding-top: var(--topbar-offset);
            }

            .topbar {
                left: 0;
                min-height: 72px;
                padding: 12px 14px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .mobile-menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .topbar-left strong {
                font-size: 14px;
            }

            .row,
            .form-grid.cols-2,
            .form-grid.cols-3,
            .form-grid.cols-2-1,
            .form-grid.cols-2-1-1 {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 16px;
            }
        }

        @media (max-width: 768px) {
            :root {
                --topbar-offset: 104px;
            }

            .topbar-left {
                width: 100%;
            }

            .topbar-left strong {
                font-size: 13px;
            }

            .content {
                padding: 14px 12px;
            }

            .card,
            .card-body {
                padding: 14px;
            }

            .table th,
            .table td {
                padding: 9px 8px;
                font-size: 13px;
                white-space: nowrap;
            }

            .btn {
                padding: 8px 12px;
            }

            .btn-sm {
                padding: 6px 10px;
                font-size: 13px;
            }

            .btn-group {
                width: 100%;
                gap: 6px;
            }

            .btn-group .btn-sm {
                min-width: 64px;
            }

            .page-header {
                margin-bottom: 18px;
            }

            .page-header-split {
                align-items: stretch;
            }

            .page-header-split .btn {
                width: 100%;
                text-align: center;
            }

            .crud-card {
                border-radius: 10px;
            }

            .crud-table-wrap {
                margin: 0 -2px;
            }

            .crud-table-wrap .table {
                min-width: 680px;
            }

            .form-actions {
                margin-top: 20px;
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 430px) {
            :root {
                --topbar-offset: 110px;
            }

            .sidebar {
                width: min(88vw, 300px);
            }

            .sidebar-header {
                padding: 0 14px 16px;
            }

            .sidebar-menu-label {
                padding: 0 10px;
                margin-top: 10px;
            }

            .sidebar-menu a {
                padding: 10px;
                font-size: 14px;
            }

            .topbar {
                padding: 10px 10px;
                min-height: 64px;
            }

            .mobile-menu-toggle {
                width: 34px;
                height: 34px;
                font-size: 20px;
            }

            .content {
                padding: 12px 10px;
            }

            .page-header {
                margin-bottom: 18px;
            }

            .page-header h1 {
                font-size: 26px;
            }

            .card,
            .card-body {
                padding: 12px;
                border-radius: 6px;
            }

            .table-responsive {
                margin: 0 -2px;
            }

            .table th,
            .table td {
                font-size: 12px;
                padding: 8px 6px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-control,
            .form-select {
                padding: 9px;
                font-size: 13px;
            }

            .pagination a,
            .pagination span {
                padding: 6px 9px;
                font-size: 12px;
            }
        }

        body.menu-open {
            overflow: hidden;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>KS OFICINA</h2>
            <p>Painel Administrativo</p>
        </div>
        <span class="sidebar-menu-label">Navegação</span>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">Produtos</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="nav-icon">🏷️</span>
                    <span class="nav-text">Categorias</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span class="nav-icon">🔧</span>
                    <span class="nav-text">Serviços</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                    <span class="nav-icon">🏢</span>
                    <span class="nav-text">Fornecedores</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                    <span class="nav-icon">🌐</span>
                    <span class="nav-text">Ver Site</span>
                </a>
            </li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST" class="sidebar-logout-form">
                    @csrf
                    <button type="submit" class="sidebar-logout-btn">
                        <span class="nav-icon">🚪</span>
                        <span class="nav-text">Sair</span>
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Abrir menu" aria-expanded="false">⋯</button>
                <strong>Bem-vindo, {{ Auth::user()->name }}</strong>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButton = document.getElementById('mobileMenuToggle');
            const sidebar = document.querySelector('.sidebar');

            if (!toggleButton || !sidebar) {
                return;
            }

            function updateToggleState(isOpen) {
                toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                toggleButton.classList.toggle('is-active', isOpen);
                document.body.classList.toggle('menu-open', isOpen && window.innerWidth <= 1024);
            }

            toggleButton.addEventListener('click', function () {
                const isOpen = sidebar.classList.toggle('open');
                updateToggleState(isOpen);
            });

            document.addEventListener('click', function (event) {
                if (window.innerWidth > 1024) {
                    return;
                }

                const clickedInsideSidebar = sidebar.contains(event.target);
                const clickedToggleButton = toggleButton.contains(event.target);

                if (!clickedInsideSidebar && !clickedToggleButton) {
                    sidebar.classList.remove('open');
                    updateToggleState(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 1024) {
                    sidebar.classList.remove('open');
                    updateToggleState(false);
                }
            });

            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 1024) {
                        sidebar.classList.remove('open');
                        updateToggleState(false);
                    }
                });
            });
        });
    </script>

    @include('layouts.partials.confirm-dialog')
    @include('layouts.partials.notification')

    @yield('scripts')
</body>
</html>
