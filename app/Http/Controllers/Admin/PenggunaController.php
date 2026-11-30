<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePenggunaRequest;
use App\Http\Requests\UpdatePenggunaRequest;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $pengguna = Pengguna::orderBy('nama')->paginate(10);

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create(): View
    {
        return view('admin.pengguna.create');
    }

    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        Pengguna::create($request->validated());

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(UpdatePenggunaRequest $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id_pengguna === $request->user()->id_pengguna
            && $request->input('peran') !== $pengguna->peran->value) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id_pengguna === $request->user()->id_pengguna) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        try {
            $pengguna->delete();
        } catch (QueryException) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena sudah tercatat pada pengaduan atau riwayat audit.'
            );
        }

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
