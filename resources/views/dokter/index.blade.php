<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokter — {{ config('clinic.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
</head>
<body style="min-height:100vh;display:grid;place-items:center;background:var(--bg);padding:24px">
    <main style="background:#fff;border-radius:20px;padding:40px;max-width:440px;text-align:center;box-shadow:var(--shadow)">
        <h1 style="font-size:22px;margin-bottom:8px">Halo, {{ auth()->user()->name }}</h1>
        <p style="color:var(--ink-soft);margin-bottom:22px">Halaman dokter (antrean pasien, hasil prediksi Naive Bayes, dan input tindakan final) akan dibuat pada tahap berikutnya.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline" type="submit">Keluar</button>
        </form>
    </main>
</body>
</html>
