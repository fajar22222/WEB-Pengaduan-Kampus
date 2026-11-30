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
                    <label for="lokasi">Lokasi / Alamat</label>
                    <input id="lokasi" name="lokasi" class="input" required maxlength="255"
                           list="daftar-lokasi" value="{{ old('lokasi') }}"
                           placeholder="Ketik lokasi atau pilih dari saran"
                           aria-describedby="lokasi-hint lokasi-error" @error('lokasi') aria-invalid="true" @enderror>
                    <datalist id="daftar-lokasi">
                        @foreach ($lokasi as $item)
                            <option value="{{ $item->label() }}"></option>
                        @endforeach
                    </datalist>
                    <div id="lokasi-hint" class="hint">Anda bisa memilih saran yang ada atau mengetik lokasi baru.</div>
                    @error('lokasi')
                        <div id="lokasi-error" class="error" role="alert">{{ $message }}</div>
                    @enderror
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
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Kirim Pengaduan</button>
                <a class="btn btn--ghost" href="{{ route('pengaduan.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
