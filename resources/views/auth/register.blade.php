@extends('layouts.auth')

@section('title', 'Buat Akun')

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
                    Buat akun pelapor untuk mengirim dan memantau pengaduan fasilitas kampus
                    secara cepat, terstruktur, dan transparan.
                </p>
                <div class="login-photo-tags" aria-label="Tag SiLafKa">
                    <span class="login-tag"># SiLafKa</span>
                    <span class="login-tag"># Layanan Fasilitas</span>
                    <span class="login-tag"># Kampus</span>
                </div>
            </div>
        </section>

        <section class="login-form-panel" aria-labelledby="register-title">
            <div class="login-form-topbar">
                <a href="{{ route('login') }}" class="login-icon-btn" aria-label="Kembali ke halaman masuk">
                    <x-icon name="arrow-left" />
                </a>
                <a href="{{ route('login') }}" class="login-pill-btn">Masuk</a>
            </div>

            <div class="login-form-wrap">
                <header class="login-head">
                    <p class="login-kicker">Mulai Bergabung</p>
                    <h2 id="register-title">Buat akun SiLafKa</h2>
                    <p>Lengkapi data berikut untuk mendaftar sebagai pelapor fasilitas kampus.</p>
                </header>

                <div class="alert alert--error login-alert" role="alert" aria-live="assertive"
                     @if (! $errors->any()) hidden @endif>
                    {{ $errors->first() }}
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="login-form"
                      autocomplete="on" data-login-form>
                    @csrf

                    <div class="login-field">
                        <label class="login-label" for="nama">Nama lengkap</label>
                        <div class="login-input">
                            <x-icon name="users" class="login-input-icon" />
                            <input id="nama" type="text" name="nama" value="{{ old('nama') }}"
                                   class="login-control" required autofocus autocomplete="name"
                                   placeholder="Nama lengkap"
                                   aria-describedby="nama-error" @error('nama') aria-invalid="true" @enderror>
                        </div>
                        @error('nama')
                            <p id="nama-error" class="login-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label class="login-label" for="email">Email</label>
                        <div class="login-input">
                            <x-icon name="mail" class="login-input-icon" />
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   class="login-control" required autocomplete="username"
                                   placeholder="nama@kampus.ac.id"
                                   aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                        </div>
                        @error('email')
                            <p id="email-error" class="login-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-grid-2">
                        <div class="login-field">
                            <label class="login-label" for="nomor_induk">Nomor induk <span class="login-label-opt">(opsional)</span></label>
                            <div class="login-input">
                                <x-icon name="document" class="login-input-icon" />
                                <input id="nomor_induk" type="text" name="nomor_induk" value="{{ old('nomor_induk') }}"
                                       class="login-control" autocomplete="off" placeholder="NIM / NIP"
                                       aria-describedby="nomor_induk-error" @error('nomor_induk') aria-invalid="true" @enderror>
                            </div>
                            @error('nomor_induk')
                                <p id="nomor_induk-error" class="login-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label class="login-label" for="peran">Peran</label>
                            <div class="login-input">
                                <x-icon name="shield-check" class="login-input-icon" />
                                <select id="peran" name="peran" class="login-control login-select" required
                                        aria-describedby="peran-error" @error('peran') aria-invalid="true" @enderror>
                                    <option value="" disabled @selected(old('peran') === null || old('peran') === '')>Pilih peran</option>
                                    @foreach ($peran as $item)
                                        <option value="{{ $item->value }}" @selected(old('peran') === $item->value)>
                                            {{ $item->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('peran')
                                <p id="peran-error" class="login-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="login-field">
                        <label class="login-label" for="password">Kata sandi</label>
                        <div class="login-input login-input--password">
                            <x-icon name="lock" class="login-input-icon" />
                            <input id="password" type="password" name="password" class="login-control"
                                   required autocomplete="new-password" placeholder="Minimal 8 karakter"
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

                    <div class="login-field">
                        <label class="login-label" for="password_confirmation">Konfirmasi kata sandi</label>
                        <div class="login-input">
                            <x-icon name="lock" class="login-input-icon" />
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="login-control" required autocomplete="new-password"
                                   placeholder="Ulangi kata sandi">
                        </div>
                    </div>

                    <button class="login-submit" type="submit" data-auth-submit>
                        <span class="login-submit-spinner" aria-hidden="true"></span>
                        <span data-submit-label>Buat Akun</span>
                    </button>
                </form>

                <p class="login-switch">
                    Sudah punya akun?
                    <a class="login-link login-link--strong" href="{{ route('login') }}">Masuk</a>
                </p>
            </div>
        </section>
    </div>
@endsection
