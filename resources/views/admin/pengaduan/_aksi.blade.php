@php
    use App\Enums\StatusPengaduan;
@endphp

@if (auth()->user()->adalahAdmin())
    @if ($pengaduan->status === StatusPengaduan::Menunggu)
        <form method="POST" action="{{ route('admin.pengaduan.verifikasi', $pengaduan) }}">
            @csrf
            <button class="btn btn--block" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Verifikasi Pengaduan</button>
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
            <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Disposisikan</button>
        </form>
    @elseif ($pengaduan->status === StatusPengaduan::Diproses)
        <p class="sub">Pengaduan sedang ditangani oleh {{ $pengaduan->petugas?->nama ?? 'petugas' }}.</p>
    @else
        <p class="sub">Pengaduan sudah bersifat final; tidak ada aksi lanjutan.</p>
    @endif

    @if (Route::has('admin.pengaduan.status'))
        <hr style="margin:16px 0;border:0;border-top:1px solid #e2e8f0">
        <details>
            <summary style="cursor:pointer;font-weight:600;color:#334155;font-size:13px">Ubah Status Manual</summary>
            <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="form-grid" style="margin-top:12px">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status_ubah">Status Baru</label>
                    <select id="status_ubah" name="status" class="input" required>
                        @foreach (StatusPengaduan::cases() as $s)
                            <option value="{{ $s->value }}" @selected(old('status', $pengaduan->status->value) === $s->value)>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="id_petugas_ubah">Petugas (opsional)</label>
                    <select id="id_petugas_ubah" name="id_petugas" class="input">
                        <option value="">— Tidak diubah —</option>
                        @foreach ($petugasList as $petugas)
                            <option value="{{ $petugas->id_pengguna }}" @selected((string) old('id_petugas', $pengaduan->id_petugas) === (string) $petugas->id_pengguna)>
                                {{ $petugas->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="catatan_ubah">Catatan / Tanggapan</label>
                    <textarea id="catatan_ubah" name="catatan" class="input" maxlength="2000"
                              placeholder="Opsional: keterangan perubahan status">{{ old('catatan') }}</textarea>
                </div>
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Simpan Status</button>
            </form>
        </details>
    @endif
@elseif (auth()->user()->adalahPetugas() && $pengaduan->status === StatusPengaduan::Diproses)
    @can('selesaikan', $pengaduan)
        @if (Route::has('tugas.selesai'))
            <form method="POST" action="{{ route('tugas.selesai', $pengaduan) }}" class="form-grid">
                @csrf
                <div class="field">
                    <label for="catatan">Catatan Hasil</label>
                    <textarea id="catatan" name="catatan" class="input" maxlength="2000"
                              placeholder="Contoh: Komponen sudah diganti dan diuji.">{{ old('catatan') }}</textarea>
                    <div class="hint">Opsional, akan tampil di linimasa pengaduan.</div>
                </div>
                <button class="btn" style="background:#1E45FB;border-color:#1E45FB;color:#fff" type="submit">Tandai Selesai</button>
            </form>
        @endif
    @else
        <p class="sub">Tugas ini bukan tanggung jawab Anda.</p>
    @endcan
@else
    <p class="sub">Tidak ada aksi yang tersedia untuk peran atau status ini.</p>
@endif
