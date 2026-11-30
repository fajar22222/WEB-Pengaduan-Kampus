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
<div class="shell">
    @include('layouts.partials.sidebar')

    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="icon-btn" type="button" data-sidebar-toggle aria-label="Buka menu"
                        aria-controls="sidebar" aria-expanded="false">
                    <x-icon name="menu" />
                </button>
                <span class="topbar-title">@yield('title', 'Dasbor')</span>
            </div>
            <div class="topbar-right">
                <span class="who">
                    <strong>{{ auth()->user()->nama }}</strong>
                    <small>{{ auth()->user()->labelPeran() }}</small>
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
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
