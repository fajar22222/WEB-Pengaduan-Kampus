@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Akun</h1>
            <p class="sub">Akun langsung dapat dipakai masuk setelah disimpan.</p>
        </div>
    </div>

    <div class="card" style="max-width:680px">
        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="form-grid">
            @csrf

            <div class="form-row">
                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" class="input" required maxlength="120"
                           value="{{ old('nama') }}">
                </div>

                <div class="field">
                    <label for="nomor_induk">NIM / NIP</label>
                    <input id="nomor_induk" name="nomor_induk" class="input" maxlength="30"
                           value="{{ old('nomor_induk') }}" placeholder="Opsional">
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" class="input" required maxlength="150"
                       value="{{ old('email') }}">
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="peran">Peran</label>
                    <select id="peran" name="peran" class="input" required>
                        @foreach (\App\Enums\Peran::cases() as $peran)
                            <option value="{{ $peran->value }}" @selected(old('peran') === $peran->value)>
                                {{ $peran->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" name="password" type="password" class="input" required minlength="8">
                    <div class="hint">Minimal 8 karakter.</div>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan</button>
                <a class="btn btn--ghost" href="{{ route('admin.pengguna.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
