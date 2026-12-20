<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#191a2e">
    <title>Masuk · Ceria</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="{{ route('login') }}" aria-label="Ceria">
            <span class="brand-mark" aria-hidden="true">😊</span>
            <span class="brand-copy">
                <strong>Ceria</strong>
                <small>CRM Workspace</small>
            </span>
        </a>

        <div class="login-intro">
            <span class="login-eyebrow">SELAMAT DATANG KEMBALI</span>
            <h1>Senang bertemu<br>lagi dengan Anda.</h1>
            <p>Masuk ke Portal Admin untuk mengelola seluruh data CRM.</p>
        </div>

        @if($errors->any())
            <div class="alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" name="username" value="{{ old('username') }}"
                   placeholder="Masukkan username" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   placeholder="Masukkan password" autocomplete="current-password" required>

            <button class="btn primary full" type="submit">Masuk ke Ceria <span aria-hidden="true">→</span></button>
        </form>

        <p class="login-footer">Kelola pelanggan dengan lebih mudah dan penuh arti.</p>
        <p class="login-footer">Sales? <a href="{{ route('sales.login') }}">Masuk ke Portal Sales</a></p>
    </main>
</body>
</html>
