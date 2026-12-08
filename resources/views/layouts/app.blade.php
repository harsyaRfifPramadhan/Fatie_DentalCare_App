@php
    $user = auth()->user();
    $isDoctor = $user->role === 'dokter';
    $menu = $isDoctor
        ? [
            ['Antrean Hari Ini', 'dokter.index', 'dokter.index|dokter.examine'],
            ['Riwayat Pasien', 'records.patients', 'records.patients|records.history'],
            ['Rekam Medis', 'records.index', 'records.index'],
        ]
        : [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['Pendaftaran Pasien', 'admin.registrations.index', 'admin.registrations.*'],
            ['Data Pasien', 'admin.patients.index', 'admin.patients.*|records.patients|records.history'],
            ['Rekam Medis', 'records.index', 'records.index'],
            ['Data Training', 'admin.training.index', 'admin.training.*'],
            ['Laporan', 'admin.reports.index', 'admin.reports.*'],
        ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('clinic.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}?v={{ filemtime(public_path('css/base.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="app">
    <aside class="side">
        <a href="{{ route($isDoctor ? 'dokter.index' : 'admin.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo-fatie.png') }}" alt="Logo {{ config('clinic.name') }}" class="logo-img">
            Fatie Dental
        </a>

        <div>
            <div class="menu-label">{{ $isDoctor ? 'MENU DOKTER' : 'MENU ADMIN' }}</div>
            <nav class="menu">
                @foreach ($menu as [$label, $route, $active])
                    <a href="{{ route($route) }}" class="{{ request()->routeIs(...explode('|', $active)) ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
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
                    <b>{{ $user->name }}</b>
                    <span>{{ $isDoctor ? 'Dokter Gigi' : 'Administrator' }}</span>
                </div>
                <div class="avatar">{{ mb_strtoupper(mb_substr($isDoctor ? preg_replace('/^drg\.?\s*/i', '', $user->name) : $user->name, 0, 1)) }}</div>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
