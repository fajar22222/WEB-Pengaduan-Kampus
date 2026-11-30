@extends('layouts.app')

@section('title', 'Ubah Akun')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Akun</h1>
            <p class="sub">Perbarui data akun atau atur ulang kata sandi.</p>
        </div>
    </div>

    <div class="card" style="max-width:680px">
        <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}" class="form-grid">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" class="input" required maxlength="120"
                           value="{{ old('nama', $pengguna->nama) }}">
                </div>

                <div class="field">
                    <label for="nomor_induk">NIM / NIP</label>
                    <input id="nomor_induk" name="nomor_induk" class="input" maxlength="30"
                           value="{{ old('nomor_induk', $pengguna->nomor_induk) }}" placeholder="Opsional">
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" class="input" required maxlength="150"
                       value="{{ old('email', $pengguna->email) }}">
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="peran">Peran</label>
                    <select id="peran" name="peran" class="input" required>
                        @foreach (\App\Enums\Peran::cases() as $peran)
                            <option value="{{ $peran->value }}"
                                @selected(old('peran', $pengguna->peran->value) === $peran->value)>
                                {{ $peran->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" class="input" minlength="8">
                    <div class="hint">Kosongkan jika tidak ingin mengubah kata sandi.</div>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan Perubahan</button>
                <a class="btn btn--ghost" href="{{ route('admin.pengguna.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
