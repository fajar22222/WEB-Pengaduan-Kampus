@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="login-page">
        <div class="login-sky" aria-hidden="true">
            <span class="login-sky-glow"></span>
            <div class="login-ambient login-ambient--one"></div>
            <div class="login-ambient login-ambient--two"></div>
            <div class="login-ambient login-ambient--three"></div>
        </div>

        <div class="login-brand">
            <span class="login-brand-mark" aria-hidden="true">
                <img src="{{ asset('images/logo-silafka.jpeg') }}" alt="">
            </span>
            <span class="login-brand-text">
                <strong>SiLafKa</strong>
                <span>Sistem Informasi Layanan Fasilitas Kampus</span>
            </span>
        </div>

        <main class="login-main">
            <section class="login-card" aria-labelledby="login-title">
                <span class="login-card-icon" aria-hidden="true">
                    <x-icon name="log-in" />
                </span>

                <header class="login-head">
                    <h1 id="login-title">Masuk dengan email</h1>
                    <p>Masukkan email dan kata sandi akun SiLafKa Anda untuk mengakses dasbor.</p>
                </header>

                <div class="alert alert--error login-alert" role="alert" aria-live="assertive"
                     @if (! $errors->any()) hidden @endif>
                    {{ $errors->first() }}
                </div>

                <form method="POST" action="{{ route('login') }}" class="login-form"
                      autocomplete="on" data-login-form>
                    @csrf

                    <div class="login-field">
                        <label class="sr-only" for="email">Email</label>
                        <div class="login-input">
                            <x-icon name="mail" class="login-input-icon" />
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   class="login-control" required autofocus autocomplete="username"
                                   placeholder="admin@kampus.ac.id"
                                   aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                        </div>
                        @error('email')
                            <p id="email-error" class="login-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label class="sr-only" for="password">Kata Sandi</label>
                        <div class="login-input login-input--password">
                            <x-icon name="lock" class="login-input-icon" />
                            <input id="password" type="password" name="password" class="login-control"
                                   required autocomplete="current-password" placeholder="Kata sandi"
                                   aria-describedby="password-error" @error('password') aria-invalid="true" @enderror>
                            <button class="login-eye" type="button" data-password-toggle
                                    aria-label="Tampilkan kata sandi" aria-pressed="false" data-terlihat="false">
                                <x-icon name="eye" class="ikon-mata" />
                                <x-icon name="eye-off" class="ikon-mata-tertutup" />
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="login-error" role="alert">{{ $message }}</p>
                        @enderror

                        <div class="login-forgot">
                            <button type="button" class="login-link" data-auth-note-target="#login-note-lupa"
                                    aria-expanded="false" aria-controls="login-note-lupa">
                                Lupa kata sandi?
                            </button>
                        </div>

                        <p id="login-note-lupa" class="login-note" hidden>
                            Reset kata sandi dilakukan oleh Admin Sarpras. Silakan hubungi pengelola SiLafKa
                            di gedung Sarpras.
                        </p>
                    </div>

                    <label class="login-remember" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat sesi saya</span>
                    </label>

                    <button class="login-submit" type="submit" data-auth-submit>
                        <span class="login-submit-spinner" aria-hidden="true"></span>
                        <span data-submit-label>Masuk</span>
                    </button>
                </form>

                <div class="login-divider">
                    <span>Atau masuk sebagai akun demo</span>
                </div>

                <div class="login-demo-grid">
                    <button class="login-demo-btn" type="button" title="Admin"
                            aria-label="Isi akun demo Admin"
                            data-demo-email="admin@gmail.com" data-demo-password="dummy123">
                        <x-icon name="shield-check" />
                    </button>
                    <button class="login-demo-btn" type="button" title="Petugas"
                            aria-label="Isi akun demo Petugas"
                            data-demo-email="rizal@gmail.com" data-demo-password="dummy123">
                        <x-icon name="wrench" />
                    </button>
                    <button class="login-demo-btn" type="button" title="Mahasiswa"
                            aria-label="Isi akun demo Mahasiswa"
                            data-demo-email="andi@gmail.com" data-demo-password="dummy123">
                        <x-icon name="users" />
                    </button>
                    <button class="login-demo-btn" type="button" title="Dosen"
                            aria-label="Isi akun demo Dosen"
                            data-demo-email="citra@gmail.com" data-demo-password="dummy123">
                        <x-icon name="briefcase" />
                    </button>
                </div>

                <p class="login-demo-hint">
                    Kata sandi akun demo: <span class="mono">dummy123</span>
                </p>

                <p class="login-switch">
                    Belum punya akun?
                    <a class="login-link login-link--strong" href="{{ route('register') }}">Buat akun</a>
                </p>
            </section>
        </main>
    </div>
@endsection
