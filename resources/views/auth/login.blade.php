@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card auth-card--split">
        <section class="auth-showcase" aria-label="Tentang sistem pengaduan">
            <div>
                <p class="auth-eyebrow">Anda bisa dengan mudah</p>
                <h2 class="auth-headline">Percepat pekerjaan Anda dengan aplikasi web kampus.</h2>
            </div>
            <div class="auth-partners">
                <span class="auth-partners-label">Didukung oleh</span>
                <div class="auth-partner-row">
                    <span class="auth-partner">Universitas Halu Oleo</span>
                    <span class="auth-partner">Fakultas MIPA</span>
                    <span class="auth-partner">Sarpras Kampus</span>
                </div>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-brand">
                <div class="mark" aria-hidden="true">PF</div>
                <h1>Masuk ke Akun Anda</h1>
                <p>Laporkan kerusakan fasilitas atau tindaklanjuti aduan yang masuk.</p>
            </div>

            <div class="alert alert--error" role="alert" aria-live="assertive" @if (! $errors->any()) hidden @endif>
                {{ $errors->first() }}
            </div>

            <form method="POST" action="{{ route('login') }}" class="auth-form" autocomplete="on">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="input" required autofocus autocomplete="username"
                           placeholder="nama@kampus.ac.id"
                           aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                    @error('email')
                        <p id="email-error" class="auth-inline-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="password-wrap">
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

                <button class="btn auth-submit" type="submit">Masuk</button>
            </form>

            <div class="demo-box">
                <strong>Akun demo</strong> — kata sandi: <span class="mono">dummy123</span><br>
                Admin: admin@gmail.com · Petugas: rizal@gmail.com<br>
                Mahasiswa: andi@gmail.com · Dosen: citra@gmail.com
            </div>

            <p class="auth-foot">Akun dibuat oleh Admin Sarpras. Tidak ada pendaftaran mandiri.</p>
        </section>
    </div>
@endsection
