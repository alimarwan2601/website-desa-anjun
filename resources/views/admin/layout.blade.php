<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin Desa Anjun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}?v=2">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('images/logo-purwakarta.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="{{ route('admin.dashboard') }}">
   <img src="{{ asset('images/logo-purwakarta.png') }}" alt="Logo Purwakarta" class="brand-logo" style="width: 40px; height: 40px; object-fit: contain; flex-shrink: 0;">
            <span>
                <strong>DESA ANJUN</strong>
                <small>Panel Admin</small>
            </span>
        </a>

        <div class="sidebar-label">MENU UTAMA</div>
        <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'selected' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="side-link {{ request()->routeIs('admin.news.*') ? 'selected' : '' }}" href="{{ route('admin.news.index') }}">Berita Desa</a>
        <a class="side-link {{ request()->routeIs('admin.potentials.*') ? 'selected' : '' }}" href="{{ route('admin.potentials.index') }}">Potensi Desa</a>
        <a class="side-link {{ request()->routeIs('admin.complaints.*') ? 'selected' : '' }}" href="{{ route('admin.complaints.index') }}">Pengaduan</a>
        <a class="side-link {{ request()->routeIs('admin.profile.*') ? 'selected' : '' }}" href="{{ route('admin.profile.edit') }}">Profil Desa</a>

        <div class="sidebar-bottom">
            <a class="side-link" href="{{ route('home') }}" target="_blank">Lihat Website ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="side-link side-button">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <span>Panel Pengelola Website Pemerintah Desa Anjun</span>
            <span class="admin-user">{{ auth()->user()->name ?? 'Administrator' }}</span>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>