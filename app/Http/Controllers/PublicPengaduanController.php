<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengaduanPublikRequest;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Services\PengaduanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPengaduanController extends Controller
{
    public function __construct(private readonly PengaduanService $service)
    {
    }

    public function create(): View
    {
        return view('pengaduan.publik-create', [
            'kategori' => KategoriKerusakan::orderBy('nama_kategori')->get(),
            'lokasi' => Lokasi::orderBy('nama_gedung')->orderBy('nama_ruangan')->get(),
        ]);
    }

    public function store(StorePengaduanPublikRequest $request): RedirectResponse
    {
        $pengaduan = $this->service->buatDariPublik($request->validated());

        return redirect()->route('lapor.sukses', $pengaduan->nomor_tiket);
    }

    public function sukses(string $nomorTiket): View
    {
        $pengaduan = $this->cariByNomorTiket($nomorTiket);
        abort_unless($pengaduan, 404);

        return view('pengaduan.publik-sukses', [
            'pengaduan' => $pengaduan,
        ]);
    }

    public function cekForm(): View
    {
        return view('pengaduan.cek-status');
    }

    public function cekSubmit(Request $request): View
    {
        $data = $request->validate([
            'nomor_tiket' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100'],
        ]);

        $nomor = trim($data['nomor_tiket']);
        $email = mb_strtolower(trim($data['email']));

        $hasil = $this->cariByNomorTiket($nomor);

        if ($hasil && mb_strtolower((string) $hasil->pelapor?->email) !== $email) {
            $hasil = null;
        }

        if ($hasil) {
            $hasil->load(['lokasi', 'kategori', 'riwayat.pengguna']);
        }

        return view('pengaduan.cek-status', [
            'hasil' => $hasil,
            'dicari' => true,
            'nomorTiket' => $nomor,
            'email' => $data['email'],
        ]);
    }

    private function cariByNomorTiket(string $nomorTiket): ?Pengaduan
    {
        if (! preg_match('/^PGD-(\d{4})-(\d+)$/', trim($nomorTiket), $m)) {
            return null;
        }

        $id = (int) $m[2];

        return Pengaduan::with('pelapor')->find($id);
    }
}
