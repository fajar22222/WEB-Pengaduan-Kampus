<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $pengguna = auth()->user();
    $ruteCari = $pengguna->adalahAdmin()
        ? route('admin.pengaduan.index')
        : ($pengguna->adalahPelapor() ? route('pengaduan.index') : route('tugas.index'));
    $ruteAktivitas = $pengguna->adalahAdmin()
        ? route('admin.audit.index')
        : ($pengguna->adalahPelapor() ? route('pengaduan.index') : route('tugas.index'));
@endphp

<div class="app-frame">
    <div class="shell">
        @include('layouts.partials.sidebar')

        <div class="main">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-btn" type="button" data-sidebar-toggle aria-label="Buka menu"
                            aria-controls="sidebar" aria-expanded="false">
                        <x-icon name="menu" />
                    </button>
                    <span class="topbar-divider"></span>
                    <span class="topbar-icon"><x-icon name="home" /></span>
                    <span class="topbar-title">@yield('title', 'Dasbor')</span>
                </div>

                <div class="topbar-right">
                    <form method="GET" action="{{ $ruteCari }}" class="topbar-search" role="search">
                        <x-icon name="magnifier" />
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari pengaduan..." aria-label="Cari pengaduan">
                    </form>

                    <a class="topbar-icon-btn" href="{{ $ruteAktivitas }}" aria-label="Lihat aktivitas">
                        <x-icon name="bell" />
                    </a>

                    <span class="who">
                        <strong>{{ $pengguna->nama }}</strong>
                        <small>{{ $pengguna->labelPeran() }}</small>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn--ghost btn--sm" type="submit">
                            <x-icon name="logout" />
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="content">
                <x-flash />
                @yield('content')
            </main>
        </div>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
