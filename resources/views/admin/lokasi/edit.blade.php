@extends('layouts.app')

@section('title', 'Ubah Lokasi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Lokasi</h1>
            <p class="sub">Perbarui data lokasi yang sudah ada.</p>
        </div>
    </div>

    <div class="card" style="max-width:640px">
        <form method="POST" action="{{ route('admin.lokasi.update', $lokasi) }}" class="form-grid">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nama_gedung">Nama Gedung</label>
                <input id="nama_gedung" name="nama_gedung" class="input" required maxlength="100"
                       value="{{ old('nama_gedung', $lokasi->nama_gedung) }}">
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="lantai_gedung">Lantai</label>
                    <input id="lantai_gedung" name="lantai_gedung" class="input" required maxlength="20"
                           value="{{ old('lantai_gedung', $lokasi->lantai_gedung) }}">
                </div>

                <div class="field">
                    <label for="nama_ruangan">Nama Ruangan</label>
                    <input id="nama_ruangan" name="nama_ruangan" class="input" required maxlength="100"
                           value="{{ old('nama_ruangan', $lokasi->nama_ruangan) }}">
                </div>
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="input" maxlength="1000">{{ old('deskripsi', $lokasi->deskripsi) }}</textarea>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan Perubahan</button>
                <a class="btn btn--ghost" href="{{ route('admin.lokasi.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
