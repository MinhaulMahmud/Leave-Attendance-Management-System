<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
    <style>
        :root {
            --sidebar-width: 260px;
            --navbar-height: 64px;
            --primary: #4f46e5;
            --primary-light: #eef2ff;
        }
        body {
            background: #f5f6fa;
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
        }
        .topbar {
            height: var(--navbar-height);
            background: #fff;
            border-bottom: 1px solid #e9edf4;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .topbar-brand {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }
        .topbar-brand:hover { color: var(--primary); }
        .topbar-brand svg { flex-shrink: 0; }
        .topbar-nav {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            flex: 1;
            overflow: visible;
        }
        .topbar-nav .nav-link {
            color: #64748b;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            transition: all 0.15s;
            white-space: nowrap;
            text-decoration: none;
        }
        .topbar-nav .nav-link:hover,
        .topbar-nav .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: auto;
            flex-shrink: 0;
        }
        .btn-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            position: relative;
            transition: all 0.15s;
        }
        .btn-icon:hover { background: #f1f5f9; color: #1e293b; }
        .btn-icon .badge {
            position: absolute;
            top: 2px;
            right: 2px;
            font-size: 0.6rem;
            padding: 0.15rem 0.35rem;
            min-width: 16px;
        }
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem 0.35rem 0.5rem;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.15s;
        }
        .user-dropdown .dropdown-toggle:hover { background: #f1f5f9; }
        .user-dropdown .dropdown-toggle::after { display: none; }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }
        .page-content { padding: 1.5rem; max-width: 1400px; margin: 0 auto; }
        .page-header {
            margin-bottom: 1.5rem;
        }
        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }
        .page-header p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s;
        }
        .card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 1rem 1.5rem;
            color: #0f172a;
        }
        .card-body { padding: 1.5rem; }
        .table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            border-bottom-width: 1px;
            padding: 0.75rem 1rem;
        }
        .table td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            color: #334155;
        }
        .table > :not(caption) > * > * { border-bottom-color: #f1f5f9; }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background: #fafbfc; }
        .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1.25rem;
            transition: all 0.15s;
        }
        .btn-sm { padding: 0.3rem 0.75rem; font-size: 0.8rem; border-radius: 8px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #4338ca; border-color: #4338ca; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79,70,229,0.25); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .page-link { color: var(--primary); border-radius: 8px !important; margin: 0 2px; border: none; font-weight: 600; }
        .page-link:hover { color: #4338ca; background: var(--primary-light); }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #e2e8f0;
            padding: 0.55rem 0.9rem;
            font-size: 0.875rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
        }
        .badge { font-weight: 600; padding: 0.35em 0.7em; border-radius: 8px; font-size: 0.75rem; }
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
        }
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .modal-header {
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
        }
        .modal-body { padding: 1.5rem; }
        .modal-footer {
            border-top: 1px solid #f1f5f9;
            padding: 1rem 1.5rem;
        }
        .pagination { margin-bottom: 0; }
        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            padding: 0.5rem;
        }
        .dropdown-item {
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
        }
        .dropdown-item:hover { background: var(--primary-light); color: var(--primary); }
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            color: #64748b;
        }
        .navbar-toggler:focus { box-shadow: none; }
        @media (max-width: 767.98px) {
            .topbar-nav { display: none; }
            .topbar-nav.show { display: flex; position: absolute; top: var(--navbar-height); left: 0; right: 0; background: #fff; border-bottom: 1px solid #e9edf4; padding: 0.75rem 1.5rem; flex-wrap: wrap; }
            .page-content { padding: 1rem; }
            .topbar { padding: 0 1rem; }
            .table-responsive-cards table,
            .table-responsive-cards thead,
            .table-responsive-cards tbody,
            .table-responsive-cards th,
            .table-responsive-cards td,
            .table-responsive-cards tr { display: block; }
            .table-responsive-cards thead { display: none; }
            .table-responsive-cards td {
                padding: 0.5rem 1rem;
                text-align: right;
                border-bottom: none;
            }
            .table-responsive-cards td::before {
                content: attr(data-label);
                float: left;
                font-weight: 700;
                color: #64748b;
                font-size: 0.75rem;
                text-transform: uppercase;
            }
            .table-responsive-cards tr {
                border: 1px solid #f1f5f9;
                border-radius: 12px;
                margin-bottom: 0.75rem;
                padding: 0.5rem 0;
                background: #fff;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="topbar">
            <button class="navbar-toggler d-md-none" type="button" onclick="document.getElementById('mobileNav').classList.toggle('show')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>

            <a href="{{ url('/home') }}" class="topbar-brand">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                    <path d="M9 14l2 2 4-4"/>
                </svg>
                {{ config('app.name', 'LMS') }}
            </a>

            @auth
            <div class="topbar-nav" id="mobileNav">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') || request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

                <a href="{{ route('leave-requests.index') }}" class="nav-link {{ request()->routeIs('leave-requests.*') ? 'active' : '' }}">Leave Requests</a>

                <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">Attendance</a>

                @can('view reports')
                <div class="dropdown d-inline-block">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                        Reports
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('reports.leave') }}">Leave Report</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.attendance') }}">Attendance Report</a></li>
                    </ul>
                </div>
                @endcan

                @hasanyrole('admin|hr')
                <div class="dropdown d-inline-block">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                        Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Users</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.leave-types.index') }}">Leave Types</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.holidays.index') }}">Holidays</a></li>
                        @hasanyrole('admin')
                        <li><hr class="dropdown-divider"></li>
                        <li><span class="dropdown-item-text small text-muted">Settings</span></li>
                        @endhasanyrole
                    </ul>
                </div>
                @endhasanyrole
            </div>

            <div class="topbar-right">
                <a href="{{ route('notifications.index') }}" class="btn-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @php
                        try { $unreadCount = auth()->user()->unreadNotifications->count(); } catch (\Exception $e) { $unreadCount = 0; }
                    @endphp
                    @if ($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                    @endif
                </a>

                <div class="dropdown user-dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar">{{ substr(Auth::user()->name, 0, 2) }}</div>
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                        @php $roleBadge = auth()->user()->roles->first()?->name ?? 'user'; @endphp
                        <span class="badge bg-{{ $roleBadge === 'admin' ? 'danger' : ($roleBadge === 'hr' ? 'primary' : ($roleBadge === 'manager' ? 'warning text-dark' : 'secondary')) }} d-none d-lg-inline ms-1" style="font-size:0.6rem;text-transform:uppercase;">{{ $roleBadge }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small">{{ Auth::user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}">Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    </ul>
                </div>
            </div>
            @endauth

            @guest
            <div class="topbar-right ms-auto">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Log in</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endif
            </div>
            @endguest
        </div>

        <div class="page-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
