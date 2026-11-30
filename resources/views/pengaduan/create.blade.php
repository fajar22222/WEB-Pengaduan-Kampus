@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Buat Pengaduan</h1>
            <p class="sub">Jelaskan kerusakan fasilitas secara jelas agar mudah ditindaklanjuti.</p>
        </div>
    </div>

    <div class="card" style="max-width:720px">
        <form method="POST" action="{{ route('pengaduan.store') }}" class="form-grid">
            @csrf

            <div class="form-row">
                <div class="field">
                    <label for="id_lokasi">Lokasi</label>
                    <select id="id_lokasi" name="id_lokasi" class="input" required>
                        <option value="">Pilih lokasi</option>
                        @foreach ($lokasi as $item)
                            <option value="{{ $item->id_lokasi }}" @selected(old('id_lokasi') == $item->id_lokasi)>
                                {{ $item->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="id_kategori">Kategori Kerusakan</label>
                    <select id="id_kategori" name="id_kategori" class="input" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}" @selected(old('id_kategori') == $item->id_kategori)>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="judul">Judul Pengaduan</label>
                <input id="judul" name="judul" class="input" required maxlength="150"
                       value="{{ old('judul') }}" placeholder="Contoh: AC ruang kelas bocor">
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi Kerusakan</label>
                <textarea id="deskripsi" name="deskripsi" class="input" required maxlength="5000"
                          placeholder="Jelaskan kondisi kerusakan, sejak kapan, dan dampaknya.">{{ old('deskripsi') }}</textarea>
                <div class="hint">Maksimal 5000 karakter.</div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Kirim Pengaduan</button>
                <a class="btn btn--ghost" href="{{ route('pengaduan.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
