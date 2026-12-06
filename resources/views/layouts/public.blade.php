<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SILAFKA') — SILAFKA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="public-body">
<div class="public-shell">
    <header class="public-topbar">
        <a class="public-brand" href="{{ route('beranda') }}">
            <img class="public-brand-logo" src="{{ asset('images/logo-silafka.jpeg') }}" alt="Logo SILAFKA">
            <span class="public-brand-name">SILAFKA</span>
        </a>
        <nav class="public-nav">
            <a class="public-nav-link {{ request()->routeIs('beranda', 'lapor.create') ? 'is-active' : '' }}" href="{{ route('beranda') }}">Lapor Kerusakan</a>
            <a class="public-nav-link {{ request()->routeIs('lapor.cek*') ? 'is-active' : '' }}" href="{{ route('lapor.cek') }}">Cek Status</a>
            <a class="public-login-btn" href="{{ route('login') }}">
                <x-icon name="lock" /> Login Admin
            </a>
        </nav>
    </header>

    <main class="public-main">
        @if (session('success'))
            <div class="alert alert--ok" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert--danger" role="alert">
                <strong>Periksa kembali input Anda.</strong>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="public-footer">
        <div class="public-footer-inner">
            <span class="public-footer-brand">
                <img src="{{ asset('images/logo-silafka.jpeg') }}" alt="" class="public-footer-logo">
                SILAFKA
            </span>
            <span class="public-footer-divider" aria-hidden="true"></span>
            <span class="public-footer-text">&copy; {{ date('Y') }} Sistem Laporan Fasilitas Kampus</span>
        </div>
    </footer>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
