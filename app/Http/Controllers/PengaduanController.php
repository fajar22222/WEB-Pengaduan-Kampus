<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengaduanRequest;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Services\PengaduanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function __construct(private readonly PengaduanService $service)
    {
    }

    public function index(Request $request): View
    {
        $query = Pengaduan::with(['lokasi', 'kategori'])
            ->where('id_pengguna', auth()->user()->id_pengguna);

        if ($request->filled('q')) {
            $kata = trim($request->q);
            $query->where(function ($sub) use ($kata) {
                $sub->where('judul', 'like', "%{$kata}%")
                    ->orWhere('deskripsi', 'like', "%{$kata}%");
            });
        }

        $pengaduan = $query->latest('tanggal_dibuat')
            ->paginate(10)
            ->withQueryString();

        return view('pengaduan.index', compact('pengaduan'));
    }

    public function create(): View
    {
        $lokasi = Lokasi::orderBy('nama_gedung')->orderBy('nama_ruangan')->get();
        $kategori = KategoriKerusakan::orderBy('nama_kategori')->get();

        return view('pengaduan.create', compact('lokasi', 'kategori'));
    }

    public function store(StorePengaduanRequest $request): RedirectResponse
    {
        $pengaduan = $this->service->buat($request->user(), $request->validated());

        return redirect()->route('pengaduan.show', $pengaduan)
            ->with('success', 'Pengaduan berhasil dikirim dengan nomor '.$pengaduan->nomor_tiket.'.');
    }

    public function show(Pengaduan $pengaduan): View
    {
        $this->authorize('view', $pengaduan);

        $pengaduan->load(['pelapor', 'lokasi', 'kategori', 'petugas', 'riwayat.pengguna']);

        return view('pengaduan.show', [
            'pengaduan' => $pengaduan,
            'petugasList' => Pengguna::where('peran', 'petugas')->orderBy('nama')->get(),
        ]);
    }
}
