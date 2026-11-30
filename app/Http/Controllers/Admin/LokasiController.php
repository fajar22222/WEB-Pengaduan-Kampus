<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLokasiRequest;
use App\Http\Requests\UpdateLokasiRequest;
use App\Models\Lokasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function index(): View
    {
        $lokasi = Lokasi::orderBy('nama_gedung')
            ->orderBy('lantai_gedung')
            ->orderBy('nama_ruangan')
            ->paginate(10);

        return view('admin.lokasi.index', compact('lokasi'));
    }

    public function create(): View
    {
        return view('admin.lokasi.create');
    }

    public function store(StoreLokasiRequest $request): RedirectResponse
    {
        Lokasi::create($request->validated());

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi): View
    {
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(UpdateLokasiRequest $request, Lokasi $lokasi): RedirectResponse
    {
        $lokasi->update($request->validated());

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        try {
            $lokasi->delete();
        } catch (QueryException) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih dipakai oleh pengaduan.');
        }

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
