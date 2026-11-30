@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="login-split">
        <section class="login-photo" aria-label="Gedung utama FMIPA">
            <img src="{{ asset('images/gedung-utama-fmipa.jpg') }}" alt="Gedung utama FMIPA" class="login-photo-img">
            <div class="login-photo-overlay"></div>

            <div class="login-photo-brand">
                <span class="login-brand-mark" aria-hidden="true">
                    <img src="{{ asset('images/logo-silafka.jpeg') }}" alt="">
                </span>
                <span class="login-brand-text login-brand-text--light">
                    <strong>SiLafKa</strong>
                    <span>Sistem Informasi Layanan Fasilitas Kampus</span>
                </span>
            </div>

            <div class="login-photo-content">
                <p class="login-photo-kicker">Sistem Informasi Layanan Fasilitas Kampus</p>
                <h1 class="login-photo-title">
                    Layanan Fasilitas
                    <span>Kampus</span>
                </h1>
                <p class="login-photo-lead">
                    Sistem Informasi Layanan Fasilitas Kampus (SiLafKa) untuk pelaporan, pemantauan,
                    dan pengelolaan fasilitas secara cepat dan transparan.
                </p>
                <div class="login-photo-tags" aria-label="Tag SiLafKa">
                    <span class="login-tag"># SiLafKa</span>
                    <span class="login-tag"># Layanan Fasilitas</span>
                    <span class="login-tag"># Kampus</span>
                </div>
            </div>
        </section>

        <section class="login-form-panel" aria-labelledby="login-title">
            <div class="login-form-topbar">
                <a href="{{ url('/') }}" class="login-icon-btn" aria-label="Kembali ke beranda">
                    <x-icon name="arrow-left" />
                </a>
                <a href="{{ route('register') }}" class="login-pill-btn">Buat akun</a>
            </div>

            <div class="login-form-wrap">
                <header class="login-head">
                    <p class="login-kicker">Selamat Datang Kembali</p>
                    <h2 id="login-title">Masuk ke SiLafKa</h2>
                    <p>Sistem Informasi Layanan Fasilitas Kampus — masuk untuk melanjutkan.</p>
                </header>

                <div class="alert alert--error login-alert" role="alert" aria-live="assertive"
                     @if (! $errors->any()) hidden @endif>
                    {{ $errors->first() }}
                </div>

                <form method="POST" action="{{ route('login') }}" class="login-form"
                      autocomplete="on" data-login-form>
                    @csrf

                    <div class="login-field">
                        <label class="login-label" for="email">Email</label>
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
                        <div class="login-label-row">
                            <label class="login-label" for="password">Kata Sandi</label>
                            <button type="button" class="login-link" data-auth-note-target="#login-note-lupa"
                                    aria-expanded="false" aria-controls="login-note-lupa">
                                Lupa kata sandi?
                            </button>
                        </div>
                        <div class="login-input login-input--password">
                            <x-icon name="lock" class="login-input-icon" />
                            <input id="password" type="password" name="password" class="login-control"
                                   required autocomplete="current-password" placeholder="Masukkan kata sandi"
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

                        <p id="login-note-lupa" class="login-note" hidden>
                            Reset kata sandi dilakukan oleh Admin Sarpras. Silakan hubungi pengelola SiLafKa.
                        </p>
                    </div>

                    <label class="login-remember" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya</span>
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
                        <span>Admin</span>
                    </button>
                    <button class="login-demo-btn" type="button" title="Petugas"
                            aria-label="Isi akun demo Petugas"
                            data-demo-email="rizal@gmail.com" data-demo-password="dummy123">
                        <x-icon name="wrench" />
                        <span>Petugas</span>
                    </button>
                    <button class="login-demo-btn" type="button" title="Mahasiswa"
                            aria-label="Isi akun demo Mahasiswa"
                            data-demo-email="andi@gmail.com" data-demo-password="dummy123">
                        <x-icon name="users" />
                        <span>Mahasiswa</span>
                    </button>
                    <button class="login-demo-btn" type="button" title="Dosen"
                            aria-label="Isi akun demo Dosen"
                            data-demo-email="citra@gmail.com" data-demo-password="dummy123">
                        <x-icon name="briefcase" />
                        <span>Dosen</span>
                    </button>
                </div>

                <p class="login-switch">
                    Belum punya akun?
                    <a class="login-link login-link--strong" href="{{ route('register') }}">Buat akun</a>
                </p>
            </div>
        </section>
    </div>
@endsection
