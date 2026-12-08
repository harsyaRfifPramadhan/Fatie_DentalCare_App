<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ config('clinic.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}?v={{ filemtime(public_path('css/base.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}?v={{ filemtime(public_path('css/register.css')) }}">
</head>
<body>
@php($wa = 'https://wa.me/' . config('clinic.whatsapp') . '?text=' . urlencode('Halo Fatie Dental Care, saya ingin bertanya tentang pendaftaran.'))
<header class="rg-nav">
    <div class="rg-wrap">
        <a href="{{ route('landing') }}" class="logo">
            <img src="{{ asset('images/logo-fatie.png') }}" alt="Logo {{ config('clinic.name') }}" class="logo-img">
            <span>Fatie Dental<small>Care</small></span>
        </a>
        <div class="rg-nav-actions">
            <a href="{{ route('landing') }}" class="btn btn-outline">← Beranda</a>
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-primary">Tanya via WhatsApp</a>
        </div>
    </div>
</header>
<main class="rg-main">
    <div class="rg-wrap">@yield('content')</div>
</main>
<footer class="rg-foot">
    <div class="rg-wrap">© {{ date('Y') }} {{ config('clinic.name') }} · {{ config('clinic.address') }} · {{ config('clinic.phone') }}</div>
</footer>
@stack('scripts')
</body>
</html>
