@php
    use App\Enums\StatusPengaduan;
@endphp

@if (auth()->user()->adalahAdmin())
    @if ($pengaduan->status === StatusPengaduan::Menunggu)
        <form method="POST" action="{{ route('admin.pengaduan.verifikasi', $pengaduan) }}">
            @csrf
            <button class="btn btn--block" type="submit">Verifikasi Pengaduan</button>
        </form>

        <form method="POST" action="{{ route('admin.pengaduan.tolak', $pengaduan) }}" class="form-grid"
              style="margin-top:14px">
            @csrf
            <div class="field">
                <label for="alasan">Alasan Penolakan</label>
                <textarea id="alasan" name="alasan" class="input" required maxlength="2000"
                          placeholder="Wajib diisi jika pengaduan ditolak.">{{ old('alasan') }}</textarea>
            </div>
            <button class="btn btn--danger" type="submit">Tolak Pengaduan</button>
        </form>
    @elseif ($pengaduan->status === StatusPengaduan::Diverifikasi)
        <form method="POST" action="{{ route('admin.pengaduan.disposisi', $pengaduan) }}" class="form-grid">
            @csrf
            <div class="field">
                <label for="id_petugas">Petugas Penangani</label>
                <select id="id_petugas" name="id_petugas" class="input" required>
                    <option value="">Pilih petugas</option>
                    @foreach ($petugasList as $petugas)
                        <option value="{{ $petugas->id_pengguna }}" @selected(old('id_petugas') == $petugas->id_pengguna)>
                            {{ $petugas->nama }}
                        </option>
                    @endforeach
                </select>
                <div class="hint">Status akan berubah menjadi Diproses setelah disposisi.</div>
            </div>
            <button class="btn" type="submit">Disposisikan</button>
        </form>
    @elseif ($pengaduan->status === StatusPengaduan::Diproses)
        <p class="sub">Pengaduan sedang ditangani oleh {{ $pengaduan->petugas?->nama ?? 'petugas' }}.</p>
    @else
        <p class="sub">Pengaduan sudah bersifat final; tidak ada aksi lanjutan.</p>
    @endif
@elseif (auth()->user()->adalahPetugas() && $pengaduan->status === StatusPengaduan::Diproses)
    <p class="sub">Gunakan halaman Tugas Saya untuk menandai pekerjaan selesai.</p>
@else
    <p class="sub">Tidak ada aksi yang tersedia untuk peran atau status ini.</p>
@endif
