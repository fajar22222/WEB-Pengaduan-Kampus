<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengaduan;
use App\Http\Requests\SelesaikanPengaduanRequest;
use App\Models\Pengaduan;
use App\Services\PengaduanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function __construct(private readonly PengaduanService $service)
    {
    }

    public function index(): View
    {
        $tugas = Pengaduan::with(['lokasi', 'kategori', 'pelapor'])
            ->where('id_petugas', auth()->user()->id_pengguna)
            ->where('status', StatusPengaduan::Diproses->value)
            ->latest('tanggal_diperbarui')
            ->paginate(10);

        return view('tugas.index', compact('tugas'));
    }

    public function show(Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('view', $pengaduan);

        return redirect()->route('pengaduan.show', $pengaduan);
    }

    public function selesai(SelesaikanPengaduanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('selesaikan', $pengaduan);

        try {
            $this->service->selesaikan($pengaduan, auth()->user(), $request->validated('catatan'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditandai selesai.');
    }
}
