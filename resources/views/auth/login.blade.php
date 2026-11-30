@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="login-split">
        <aside class="login-brand" aria-label="Tentang SiLafKa">
            <div class="login-grid-pattern" aria-hidden="true"></div>

            <div class="login-brand-head">
                <span class="login-brand-mark" aria-hidden="true">
                    <x-icon name="building" />
                </span>
                <span class="login-brand-text">
                    <strong>SiLafKa</strong>
                    <span>Sistem Informasi Layanan Fasilitas Kampus</span>
                </span>
            </div>

            <div class="login-brand-quote">
                <blockquote>
                    Platform terpadu untuk pelaporan, pemantauan, dan penanganan layanan fasilitas
                    kampus secara cepat, terstruktur, dan transparan.
                </blockquote>
                <p>Sistem Informasi Layanan Fasilitas Kampus (SiLafKa)</p>
            </div>
        </aside>

        <main class="login-panel">
            <div class="login-form-wrap">
                <div class="login-mobile-brand">
                    <span class="login-brand-mark" aria-hidden="true">
                        <x-icon name="building" />
                    </span>
                    <span class="login-brand-text">
                        <strong>SiLafKa</strong>
                        <span>Sistem Informasi Layanan Fasilitas Kampus</span>
                    </span>
                </div>

                <header class="login-head">
                    <h1>Masuk ke SiLafKa</h1>
                    <p>Masukkan email dan kata sandi untuk mengakses dasbor</p>
                </header>

                <div class="alert alert--error login-alert" role="alert" aria-live="assertive"
                     @if (! $errors->any()) hidden @endif>
                    {{ $errors->first() }}
                </div>

                <form method="POST" action="{{ route('login') }}" class="login-form"
                      autocomplete="on" data-login-form>
                    @csrf

                    <div class="login-field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               class="login-control" required autofocus autocomplete="username"
                               placeholder="admin@kampus.ac.id"
                               aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                        @error('email')
                            <p id="email-error" class="login-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-field">
                        <div class="login-label-row">
                            <label for="password">Kata Sandi</label>
                            <button type="button" class="login-link" data-auth-note-target="#login-note-lupa"
                                    aria-expanded="false" aria-controls="login-note-lupa">
                                Lupa kata sandi?
                            </button>
                        </div>

                        <div class="login-input login-input--password">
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
                    </div>

                    <p id="login-note-lupa" class="login-note" hidden>
                        Reset kata sandi dilakukan oleh Admin Sarpras. Silakan hubungi pengelola SiLafKa
                        di gedung Sarpras.
                    </p>

                    <label class="login-remember" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat sesi saya</span>
                    </label>

                    <button class="login-submit" type="submit" data-auth-submit>
                        <span class="login-submit-spinner" aria-hidden="true"></span>
                        <span data-submit-label>Masuk</span>
                    </button>
                </form>

                <div class="login-foot">
                    <p>Hubungi pengelola SiLafKa jika mengalami kendala akses akun.</p>
                </div>

                <details class="login-demo">
                    <summary>Akun demo</summary>
                    <div class="login-demo-grid">
                        <button class="demo-shortcut" type="button"
                                data-demo-email="admin@gmail.com" data-demo-password="dummy123">Admin</button>
                        <button class="demo-shortcut" type="button"
                                data-demo-email="rizal@gmail.com" data-demo-password="dummy123">Petugas</button>
                        <button class="demo-shortcut" type="button"
                                data-demo-email="andi@gmail.com" data-demo-password="dummy123">Mahasiswa</button>
                        <button class="demo-shortcut" type="button"
                                data-demo-email="citra@gmail.com" data-demo-password="dummy123">Dosen</button>
                    </div>
                </details>
            </div>
        </main>
    </div>
@endsection
