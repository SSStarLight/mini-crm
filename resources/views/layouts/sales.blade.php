<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>@yield('title', 'Portal Sales') · Ceria</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="app-body sales-body">
    <div class="sales-shell">
        <aside class="sales-sidebar">
            <a class="sales-brand" href="{{ route('sales.dashboard') }}">
                <span class="brand-mark" aria-hidden="true">😊</span>
                <span><strong>Ceria</strong><small>SALES WORKSPACE</small></span>
            </a>

            <nav class="sales-nav" aria-label="Menu Portal Sales">
                <span class="sales-nav-label">WORKSPACE</span>
                <a class="{{ request()->routeIs('sales.dashboard') ? 'is-active' : '' }}" href="{{ route('sales.dashboard') }}">
                    <span aria-hidden="true">⌂</span> Dashboard
                </a>
                <a class="{{ request()->routeIs('sales.leads.*') ? 'is-active' : '' }}" href="{{ route('sales.leads.index') }}">
                    <span aria-hidden="true">↗</span> Leads
                </a>
                <a class="{{ request()->routeIs('sales.pipeline.*') ? 'is-active' : '' }}" href="{{ route('sales.pipeline.index') }}">
                    <span aria-hidden="true">▥</span> Pipeline
                </a>
                <a class="{{ request()->routeIs('sales.followups.*') ? 'is-active' : '' }}" href="{{ route('sales.followups.index') }}">
                    <span aria-hidden="true">◷</span> Follow-up
                </a>
                <a class="{{ request()->routeIs('sales.customers.*') ? 'is-active' : '' }}" href="{{ route('sales.customers.index') }}">
                    <span aria-hidden="true">◉</span> Customers
                </a>

                <span class="sales-nav-label">AKUN</span>
                <a class="{{ request()->routeIs('sales.profile.*') ? 'is-active' : '' }}" href="{{ route('sales.profile.show') }}">
                    <span aria-hidden="true">♙</span> Profil Saya
                </a>
            </nav>

            <div class="sales-sidebar-user">
                @if(auth()->user()->profile_photo)
                    <img src="{{ asset('storage/'.auth()->user()->profile_photo) }}" alt="" class="sales-avatar">
                @else
                    <span class="sales-avatar sales-avatar-fallback">
                        {{ strtoupper(mb_substr(auth()->user()->full_name ?? auth()->user()->username, 0, 1)) }}
                    </span>
                @endif
                <span class="sales-user-copy">
                    <strong>{{ auth()->user()->full_name ?? auth()->user()->username }}</strong>
                    <small>Sales</small>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="sales-logout" type="submit" aria-label="Keluar">↪</button>
                </form>
            </div>
        </aside>

        <main class="sales-main">
            <header class="sales-topbar">
                <div>
                    <span>PORTAL SALES</span>
                    <h1>@yield('page-heading', 'Selamat datang, '.(auth()->user()->full_name ?? auth()->user()->username))</h1>
                </div>
                <time datetime="{{ now()->toDateString() }}">{{ now()->translatedFormat('l, d F Y') }}</time>
            </header>
            <div class="sales-content">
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
