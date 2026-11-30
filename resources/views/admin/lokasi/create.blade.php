@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Lokasi</h1>
            <p class="sub">Lokasi dipakai pelapor untuk menunjuk tempat kerusakan.</p>
        </div>
    </div>

    <div class="card" style="max-width:640px">
        <form method="POST" action="{{ route('admin.lokasi.store') }}" class="form-grid">
            @csrf

            <div class="field">
                <label for="nama_gedung">Nama Gedung</label>
                <input id="nama_gedung" name="nama_gedung" class="input" required maxlength="100"
                       value="{{ old('nama_gedung') }}" placeholder="Contoh: Gedung A">
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="lantai_gedung">Lantai</label>
                    <input id="lantai_gedung" name="lantai_gedung" class="input" required maxlength="20"
                           value="{{ old('lantai_gedung') }}" placeholder="Contoh: 2">
                </div>

                <div class="field">
                    <label for="nama_ruangan">Nama Ruangan</label>
                    <input id="nama_ruangan" name="nama_ruangan" class="input" required maxlength="100"
                           value="{{ old('nama_ruangan') }}" placeholder="Contoh: A201">
                </div>
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="input" maxlength="1000"
                          placeholder="Keterangan tambahan (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan</button>
                <a class="btn btn--ghost" href="{{ route('admin.lokasi.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
