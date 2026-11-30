@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Kategori</h1>
            <p class="sub">Perbarui nama atau deskripsi kategori.</p>
        </div>
    </div>

    <div class="card" style="max-width:640px">
        <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="form-grid">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nama_kategori">Nama Kategori</label>
                <input id="nama_kategori" name="nama_kategori" class="input" required maxlength="100"
                       value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="input" maxlength="1000">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan Perubahan</button>
                <a class="btn btn--ghost" href="{{ route('admin.kategori.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
