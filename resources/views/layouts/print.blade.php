<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') — {{ config('clinic.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 14px; }
        .kop img { width: 70px; height: 70px; object-fit: contain; }
        .kop h1 { margin: 0; font-size: 20px; color: #0e7a70; }
        .kop p { margin: 2px 0 0; font-size: 11px; color: #444; }
        h2 { text-align: center; font-size: 14px; margin: 6px 0 4px; text-transform: uppercase; }
        .sub { text-align: center; margin: 0 0 14px; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #999; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #e3f4f1; }
        .info td { border: 0; padding: 2px 6px 2px 0; }
        .muted { color: #555; font-size: 11px; }
        .sign { width: 260px; margin-left: auto; margin-top: 30px; text-align: center; }
        .sign .space { height: 60px; }
        .toolbar { margin-bottom: 16px; }
        .toolbar button { padding: 8px 16px; background: #14998c; color: #fff; border: 0; border-radius: 6px; cursor: pointer; font-weight: bold; }
        @media print { .toolbar { display: none; } body { margin: 0; } @page { margin: 14mm; } }
    </style>
</head>
<body>
<div class="toolbar"><button onclick="window.print()">Cetak / Simpan PDF</button> <button onclick="window.close()" style="background:#777">Tutup</button></div>
<div class="kop">
    <img src="{{ asset('images/logo-fatie.png') }}" alt="Logo">
    <div>
        <h1>{{ strtoupper(config('clinic.name')) }}</h1>
        <p>{{ config('clinic.address') }} · Telp/WA {{ config('clinic.phone') }}</p>
        <p>{{ config('clinic.hours') }}</p>
    </div>
</div>
@yield('content')
<p class="muted">Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }} — Sistem Manajemen Klinik {{ config('clinic.name') }}.</p>
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
</body>
</html>
