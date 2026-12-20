<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#191a2e">
    <title>@yield('title', 'Dashboard') · Ceria</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="app-body">
    <div class="app-shell">
        <aside class="sidebar expanded" id="app-sidebar">
            <div class="sidebar-header">
                <a class="brand"
                   href="{{ auth()->user()->role === 'Sales' ? route('sales.dashboard') : route('admin.dashboard') }}"
                   aria-label="Ceria, ke Dashboard">
                    <span class="brand-mark" aria-hidden="true">😊</span>
                    <span class="brand-copy">
                        <strong>Ceria</strong>
                        <small>CRM Workspace</small>
                    </span>
                </a>
                <button class="sidebar-toggle" type="button" aria-label="Ciutkan sidebar"
                        aria-controls="app-sidebar" aria-expanded="true" data-sidebar-toggle>
                    <span aria-hidden="true">◀</span>
                </button>
            </div>

            <span class="nav-caption">MENU UTAMA</span>
            <nav class="sidebar-nav" aria-label="Menu utama" data-drag-scroll>
                <a class="nav-link {{ request()->routeIs('admin.dashboard', 'sales.dashboard', 'dashboard') ? 'is-active' : '' }}"
                   href="{{ auth()->user()->role === 'Sales' ? route('sales.dashboard') : route('admin.dashboard') }}"
                   data-tooltip="Dashboard"
                   aria-label="Dashboard"
                   @if(request()->routeIs('admin.dashboard', 'sales.dashboard', 'dashboard')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">⌂</span>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('contacts.*') ? 'is-active' : '' }}"
                   href="{{ route('contacts.index') }}"
                   data-tooltip="Contacts"
                   aria-label="Contacts"
                   @if(request()->routeIs('contacts.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">◉</span>
                    <span>Contacts</span>
                </a>
                <a class="nav-link {{ request()->routeIs('leads.*') ? 'is-active' : '' }}"
                   href="{{ route('leads.index') }}"
                   data-tooltip="Leads"
                   aria-label="Leads"
                   @if(request()->routeIs('leads.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">↗</span>
                    <span>Leads</span>
                </a>
                <a class="nav-link {{ request()->routeIs('pipeline.*') ? 'is-active' : '' }}"
                   href="{{ route('pipeline.index') }}"
                   data-tooltip="Pipeline"
                   aria-label="Pipeline"
                   @if(request()->routeIs('pipeline.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">▥</span>
                    <span>Pipeline</span>
                </a>
                <a class="nav-link {{ request()->routeIs('followups.*') ? 'is-active' : '' }}"
                   href="{{ route('followups.index') }}"
                   data-tooltip="Follow-up"
                   aria-label="Follow-up"
                   @if(request()->routeIs('followups.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">◷</span>
                    <span>Follow-up</span>
                </a>
                @if(auth()->user()->role === 'Admin')
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'is-active' : '' }}"
                       href="{{ route('reports.index') }}"
                       data-tooltip="Laporan"
                       aria-label="Laporan"
                       @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true">▤</span>
                        <span>Laporan</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.sales.*') ? 'is-active' : '' }}"
                       href="{{ route('admin.sales.index') }}"
                       data-tooltip="Pantau Sales"
                       aria-label="Pantau Sales">
                        <span class="nav-icon" aria-hidden="true">▥</span>
                        <span>Pantau Sales</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}"
                       href="{{ route('users.index') }}"
                       data-tooltip="Pengguna"
                       aria-label="Pengguna"
                       @if(request()->routeIs('users.*')) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        <span>Pengguna</span>
                    </a>
                @endif
            </nav>

            <section class="sidebar-footer" aria-label="Profil pengguna">
                <div class="user-avatar">
                    {{ strtoupper(mb_substr(auth()->user()->full_name ?? auth()->user()->username, 0, 1)) }}
                </div>
                <div class="sidebar-user">
                    <strong>{{ auth()->user()->full_name ?? auth()->user()->username }}</strong>
                    <small>{{ auth()->user()->role }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit" aria-label="Keluar" data-tooltip="Keluar">
                        <span class="logout-icon" aria-hidden="true">↪</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </section>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <span class="topbar-eyebrow">PORTAL {{ strtoupper(auth()->user()->role) }} · RUANG KERJA CERIA</span>
                    <h1>Selamat datang, {{ auth()->user()->full_name ?? auth()->user()->username }}</h1>
                </div>
                <div class="topbar-date">
                    <span class="topbar-date-icon" aria-hidden="true">◷</span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </header>

            <div class="page-content">
                @if(session('success'))
                    <div class="alert success" role="status">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert error" role="alert">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert error" role="alert">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
