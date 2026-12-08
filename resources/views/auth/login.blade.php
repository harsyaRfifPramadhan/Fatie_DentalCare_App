<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('clinic.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; padding: 24px;
               background: radial-gradient(circle at 20% 10%, #e3f4f1, #f4f8f8 60%); }
        .login-card { width: 100%; max-width: 400px; background: #fff; border-radius: 20px; padding: 36px 32px; box-shadow: 0 16px 48px rgba(15, 47, 51, .1); }
        .login-card .logo { flex-direction: column; justify-content: center; font-size: 20px; margin-bottom: 4px; }
        .login-card .sub { text-align: center; color: var(--ink-soft); font-size: 14px; margin-bottom: 26px; }
        .back { display: block; text-align: center; margin-top: 18px; font-size: 13px; color: var(--ink-soft); }
        .back:hover { color: var(--teal); }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="logo">
            <img src="{{ asset('images/logo-fatie.png') }}" alt="Logo Fatie Dental Care" class="logo-img logo-img-lg">
            Fatie Dental Care
        </div>
        <p class="sub">Masuk ke Sistem Manajemen Klinik</p>

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            @error('username')
                <div class="alert alert-error">{{ $message }}</div>
            @enderror

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" autofocus required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="role">Masuk sebagai</label>
                <select id="role" name="role">
                    <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin Klinik</option>
                    <option value="dokter" @selected(old('role') === 'dokter')>Dokter Gigi</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <a href="{{ route('landing') }}" class="back">← Kembali ke beranda</a>
    </main>
</body>
</html>
