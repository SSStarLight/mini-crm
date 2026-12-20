<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#191a2e">
    <title>Masuk Sales · Ceria</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="{{ route('sales.login') }}" aria-label="Ceria Portal Sales">
            <span class="brand-mark" aria-hidden="true">😊</span>
            <span class="brand-copy">
                <strong>Ceria</strong>
                <small>Portal Sales</small>
            </span>
        </a>

        <div class="login-intro">
            <span class="login-eyebrow">PORTAL SALES</span>
            <h1>Kelola peluang<br>penjualan Anda.</h1>
            <p>Masuk untuk mengelola Lead, pipeline, dan tindak lanjut pelanggan Anda.</p>
        </div>

        @if($errors->any())
            <div class="alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('sales.login.post') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" name="username" value="{{ old('username') }}"
                   placeholder="Masukkan username" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   placeholder="Masukkan password" autocomplete="current-password" required>

            <button class="btn primary full" type="submit">Masuk ke Portal Sales <span aria-hidden="true">→</span></button>
        </form>

        <p class="login-footer">Admin? <a href="{{ route('login') }}">Masuk ke Portal Admin</a></p>
    </main>
</body>
</html>
