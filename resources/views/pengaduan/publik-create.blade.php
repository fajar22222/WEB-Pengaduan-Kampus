@extends('layouts.public')

@section('title', 'Lapor Kerusakan')

@section('content')
    <section class="lapor-hero">
        <span class="lapor-hero-badge"><x-icon name="shield-check" /> Layanan Pelaporan Publik</span>
        <h1 class="lapor-hero-title">Lapor Kerusakan Fasilitas</h1>
        <p class="lapor-hero-sub">
            Sampaikan kerusakan fasilitas kampus dengan cepat. Tidak perlu login — cukup isi identitas
            dan detail kerusakan, lalu simpan nomor tiket untuk memantau status.
        </p>
        <ul class="lapor-hero-points">
            <li><x-icon name="check-circle" /> Tanpa login</li>
            <li><x-icon name="check-circle" /> Nomor tiket otomatis</li>
            <li><x-icon name="check-circle" /> Bisa cek status</li>
        </ul>
    </section>

    <div class="lapor-card">
        <form method="POST" action="{{ route('lapor.store') }}" class="lapor-form" data-lapor-form>
            @csrf

            <section class="lapor-section">
                <header class="lapor-section-head">
                    <span class="lapor-step" aria-hidden="true">1</span>
                    <div>
                        <h2>Data Pelapor</h2>
                        <p>Identitas ini dipakai untuk verifikasi dan pencarian status laporan.</p>
                    </div>
                </header>

                <div class="lapor-grid lapor-grid--2">
                    <div class="field">
                        <label for="nama">Nama Lengkap <span class="req" aria-hidden="true">*</span></label>
                        <input id="nama" name="nama" class="input" required maxlength="100"
                               value="{{ old('nama') }}" placeholder="Nama sesuai identitas"
                               autocomplete="name">
                        @error('nama') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="peran">Saya melapor sebagai <span class="req" aria-hidden="true">*</span></label>
                        <select id="peran" name="peran" class="input" required data-peran-select>
                            <option value="">Pilih peran</option>
                            <option value="mahasiswa" @selected(old('peran') === 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('peran') === 'dosen')>Dosen</option>
                        </select>
                        @error('peran') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
                        <input id="email" name="email" type="email" class="input" required maxlength="100"
                               value="{{ old('email') }}" placeholder="nama@email.com"
                               autocomplete="email" aria-describedby="email-hint">
                        <div id="email-hint" class="hint">Gunakan email yang sama saat cek status pengaduan.</div>
                        @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="nomor_induk" data-identitas-label>Nomor Identitas (opsional)</label>
                        <input id="nomor_induk" name="nomor_induk" class="input" maxlength="30"
                               value="{{ old('nomor_induk') }}" placeholder="Contoh: 22012345"
                               data-identitas-input aria-describedby="identitas-hint">
                        <div id="identitas-hint" class="hint" data-identitas-hint>Pilih peran agar label nomor identitas menyesuaikan.</div>
                        @error('nomor_induk') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            <section class="lapor-section">
                <header class="lapor-section-head">
                    <span class="lapor-step" aria-hidden="true">2</span>
                    <div>
                        <h2>Detail Kerusakan</h2>
                        <p>Jelaskan lokasi dan kondisi kerusakan sejelas mungkin.</p>
                    </div>
                </header>

                <div class="lapor-grid lapor-grid--2">
                    <div class="field">
                        <label for="lokasi">Lokasi / Alamat <span class="req" aria-hidden="true">*</span></label>
                        <input id="lokasi" name="lokasi" class="input" required maxlength="255"
                               list="daftar-lokasi" value="{{ old('lokasi') }}"
                               placeholder="Ketik lokasi atau pilih dari saran"
                               aria-describedby="lokasi-hint" @error('lokasi') aria-invalid="true" @enderror>
                        <datalist id="daftar-lokasi">
                            @foreach ($lokasi as $item)
                                <option value="{{ $item->label() }}"></option>
                            @endforeach
                        </datalist>
                        <div id="lokasi-hint" class="hint">Anda bisa memilih saran yang ada atau mengetik lokasi baru.</div>
                        @error('lokasi') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="id_kategori">Kategori Kerusakan <span class="req" aria-hidden="true">*</span></label>
                        <select id="id_kategori" name="id_kategori" class="input" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id_kategori }}" @selected(old('id_kategori') == $item->id_kategori)>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field lapor-field--full">
                        <label for="judul">Judul Pengaduan <span class="req" aria-hidden="true">*</span></label>
                        <input id="judul" name="judul" class="input" required maxlength="150"
                               value="{{ old('judul') }}" placeholder="Contoh: AC bocor di ruang kelas">
                        @error('judul') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>

                    <div class="field lapor-field--full">
                        <label for="deskripsi">Deskripsi Kerusakan <span class="req" aria-hidden="true">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" class="input" required maxlength="5000"
                                  placeholder="Jelaskan kondisi kerusakan, sejak kapan, dan dampaknya.">{{ old('deskripsi') }}</textarea>
                        <div class="hint">Maksimal 5000 karakter.</div>
                        @error('deskripsi') <div class="error" role="alert">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            <footer class="lapor-submit">
                <p class="lapor-submit-note"><x-icon name="lock" /> Data Anda hanya digunakan untuk verifikasi laporan.</p>
                <div class="lapor-actions">
                    <button class="btn btn--primary" type="submit" data-lapor-submit>
                        <x-icon name="plus" />
                        <span data-lapor-label>Kirim Pengaduan</span>
                    </button>
                    <a class="btn btn--teal" href="{{ route('lapor.cek') }}">
                        <x-icon name="history" /> Cek Status
                    </a>
                </div>
            </footer>
        </form>
    </div>
@endsection
