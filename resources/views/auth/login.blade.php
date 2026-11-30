@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="auth-brand">
        <div class="mark">PF</div>
        <h1>Pengaduan Fasilitas Kampus</h1>
        <p>Masuk untuk melaporkan atau menindaklanjuti kerusakan fasilitas.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert--error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="form-grid">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="input" required autofocus autocomplete="username"
                   placeholder="nama@kampus.ac.id">
        </div>

        <div class="field">
            <label for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" class="input"
                   required autocomplete="current-password" placeholder="Kata sandi">
        </div>

        <button class="btn btn--block" type="submit">Masuk</button>
    </form>

    <div class="demo-box">
        <strong>Akun demo</strong><br>
        Admin: admin@gmail.com · Petugas: rizal@gmail.com<br>
        Mahasiswa: andi@gmail.com · Dosen: (buat dari menu admin)<br>
        Kata sandi semua akun: <span class="mono">dummy123</span>
    </div>

    <p class="auth-foot">Akun dibuat oleh Admin Sarpras. Tidak ada pendaftaran mandiri.</p>
@endsection
