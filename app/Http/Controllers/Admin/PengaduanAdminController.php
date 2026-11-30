<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPengaduan;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisposisiPengaduanRequest;
use App\Http\Requests\TolakPengaduanRequest;
use App\Http\Requests\UpdateStatusPengaduanRequest;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Services\PengaduanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanAdminController extends Controller
{
    public function __construct(private readonly PengaduanService $service)
    {
    }

    public function index(Request $request): View
    {
        $query = Pengaduan::with(['pelapor', 'lokasi', 'kategori', 'petugas']);

        if (in_array($request->status, StatusPengaduan::peta(), true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        if ($request->filled('id_lokasi')) {
            $query->where('id_lokasi', $request->id_lokasi);
        }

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

        return view('admin.pengaduan.index', [
            'pengaduan' => $pengaduan,
            'statusPeta' => StatusPengaduan::peta(),
            'kategori' => KategoriKerusakan::orderBy('nama_kategori')->get(),
            'lokasi' => Lokasi::orderBy('nama_gedung')->orderBy('nama_ruangan')->get(),
            'petugasList' => Pengguna::where('peran', 'petugas')->orderBy('nama')->get(),
        ]);
    }

    public function verifikasi(Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('verifikasi', $pengaduan);

        try {
            $this->service->verifikasi($pengaduan, auth()->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengaduan berhasil diverifikasi.');
    }

    public function tolak(TolakPengaduanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('verifikasi', $pengaduan);

        try {
            $this->service->tolak($pengaduan, auth()->user(), $request->validated('alasan'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengaduan ditolak.');
    }

    public function disposisi(DisposisiPengaduanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('disposisi', $pengaduan);

        $petugas = Pengguna::findOrFail($request->validated('id_petugas'));

        try {
            $this->service->disposisi($pengaduan, auth()->user(), $petugas);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Tugas berhasil didisposisikan kepada '.$petugas->nama.'.');
    }

    public function updateStatus(UpdateStatusPengaduanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $status = StatusPengaduan::from($request->validated('status'));

        $this->service->ubahStatus(
            $pengaduan,
            $status,
            $request->user(),
            $request->validated('catatan'),
            $request->validated('id_petugas') ? (int) $request->validated('id_petugas') : null,
        );

        return back()->with('success', 'Status pengaduan diperbarui menjadi '.$status->label().'.');
    }
}
