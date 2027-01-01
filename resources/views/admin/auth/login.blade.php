<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Pemerintah Desa Anjun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}?v=2">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('images/logo-purwakarta.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body">
    <div class="login-card">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-purwakarta.png') }}" alt="Logo Purwakarta" class="brand-logo" style="width: 40px; height: 40px; object-fit: contain; flex-shrink: 0;">
            <span>
                <strong>PEMERINTAH DESA ANJUN</strong>
                <small>Panel Admin Desa</small>
            </span>
        </a>

        <h1>Masuk Admin</h1>
        <p>Masuk menggunakan akun pengelola website Pemerintah Desa Anjun.</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@anjun.desa.id" required autofocus>
            </label>
            <label>
                Password
                <input type="password" name="password" placeholder="Masukkan password" required>
            </label>
            <label class="remember-label">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </label>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>

        <a class="login-back" href="{{ route('home') }}">← Kembali ke Beranda Desa</a>
    </div>
</body>
</html>