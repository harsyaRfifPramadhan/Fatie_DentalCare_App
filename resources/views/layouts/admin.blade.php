<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('clinic.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="app">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <span class="logo-mark"><svg viewBox="0 0 24 24"><path d="M12 2c-2 0-3 .8-5 .8C4.5 2.8 3 4.6 3 7.3c0 2.2.9 3.6 1.4 5.4.6 2.2.6 4.6 1.5 7.4.4 1.3 1.3 2 2.2 2 1.3 0 1.6-1.6 1.9-3 .3-1.6.6-3 2-3s1.7 1.4 2 3c.3 1.4.6 3 1.9 3 .9 0 1.8-.7 2.2-2 .9-2.8.9-5.2 1.5-7.4.5-1.8 1.4-3.2 1.4-5.4 0-2.7-1.5-4.5-4-4.5-2 0-3-.8-5-.8z"/></svg></span>
            Fatie Dental
        </a>

        <div>
            <div class="menu-label">MENU ADMIN</div>
            <nav class="menu">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">Pendaftaran Pasien</a>
                <a href="{{ route('admin.patients.index') }}" class="{{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">Data Pasien</a>
                <span class="disabled">Rekam Medis <span class="soon">Segera</span></span>
                <a href="{{ route('admin.training.index') }}" class="{{ request()->routeIs('admin.training.*') ? 'active' : '' }}">Data Training</a>
                <span class="disabled">Laporan <span class="soon">Segera</span></span>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="side-foot">
            @csrf
            <button type="submit" class="logout">Keluar</button>
        </form>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('title', 'Dashboard')</h1>
            <div class="user">
                <div>
                    <b>{{ auth()->user()->name }}</b>
                    <span>Administrator</span>
                </div>
                <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
