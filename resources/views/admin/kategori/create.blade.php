@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Kategori</h1>
            <p class="sub">Kategori membantu admin menyaring dan mengelompokkan aduan.</p>
        </div>
    </div>

    <div class="card" style="max-width:640px">
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="form-grid">
            @csrf

            <div class="field">
                <label for="nama_kategori">Nama Kategori</label>
                <input id="nama_kategori" name="nama_kategori" class="input" required maxlength="100"
                       value="{{ old('nama_kategori') }}" placeholder="Contoh: Kelistrikan">
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="input" maxlength="1000"
                          placeholder="Keterangan tambahan (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-actions">
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan</button>
                <a class="btn btn--ghost" href="{{ route('admin.kategori.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
