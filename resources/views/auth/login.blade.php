@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card auth-card--shadcn">
        <div class="auth-icon" aria-hidden="true">
            <x-icon name="building" />
        </div>

        <div class="auth-brand">
            <h1>Masuk ke akun Anda</h1>
            <p>Masukkan email dan kata sandi untuk melanjutkan ke sistem pengaduan fasilitas.</p>
        </div>

        <div class="alert alert--error" role="alert" aria-live="assertive" @if (! $errors->any()) hidden @endif>
            {{ $errors->first() }}
        </div>

        <form method="POST" action="{{ route('login') }}" class="auth-form" autocomplete="on">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <div class="input-with-icon">
                    <span class="input-icon"><x-icon name="mail" /></span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="input" required autofocus autocomplete="username"
                           placeholder="nama@kampus.ac.id"
                           aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                </div>
                @error('email')
                    <p id="email-error" class="auth-inline-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <div class="input-with-icon password-wrap">
                    <span class="input-icon"><x-icon name="lock" /></span>
                    <input id="password" type="password" name="password" class="input"
                           required autocomplete="current-password" placeholder="Kata sandi"
                           aria-describedby="password-error" @error('password') aria-invalid="true" @enderror>
                    <button class="password-toggle" type="button" data-password-toggle
                            aria-label="Tampilkan kata sandi" aria-pressed="false" data-terlihat="false">
                        <x-icon name="eye" class="ikon-mata" />
                        <x-icon name="eye-off" class="ikon-mata-tertutup" />
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="auth-inline-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <span class="auth-hint">Lupa kata sandi? Hubungi Admin Sarpras</span>

            <button class="btn auth-submit" type="submit">Masuk</button>
        </form>

        <div class="auth-divider">Atau coba akun demo</div>

        <div class="demo-shortcuts">
            <button class="demo-shortcut" type="button"
                    data-demo-email="admin@gmail.com" data-demo-password="dummy123">Admin</button>
            <button class="demo-shortcut" type="button"
                    data-demo-email="rizal@gmail.com" data-demo-password="dummy123">Petugas</button>
            <button class="demo-shortcut" type="button"
                    data-demo-email="andi@gmail.com" data-demo-password="dummy123">Mahasiswa</button>
            <button class="demo-shortcut" type="button"
                    data-demo-email="citra@gmail.com" data-demo-password="dummy123">Dosen</button>
        </div>

        <p class="auth-foot">
            Semua akun demo memakai kata sandi <span class="mono">dummy123</span>.<br>
            Akun dibuat oleh Admin Sarpras; tidak ada pendaftaran mandiri.
        </p>
    </div>
@endsection
