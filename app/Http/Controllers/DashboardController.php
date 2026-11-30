<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $query = Pengaduan::query();

        if ($user->adalahPetugas()) {
            $query->where('id_petugas', $user->id_pengguna);
        } elseif ($user->adalahPelapor()) {
            $query->where('id_pengguna', $user->id_pengguna);
        }

        $perStatus = [];
        foreach (StatusPengaduan::cases() as $status) {
            $perStatus[$status->value] = (clone $query)
                ->where('status', $status->value)
                ->count();
        }

        $perKategori = (clone $query)
            ->join('kategori_kerusakan', 'pengaduan.id_kategori', '=', 'kategori_kerusakan.id_kategori')
            ->selectRaw('kategori_kerusakan.nama_kategori as nama, COUNT(*) as jumlah')
            ->groupBy('kategori_kerusakan.nama_kategori')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->pluck('jumlah', 'nama')
            ->all();

        $ringkasan = [
            'total' => (clone $query)->count(),
            'per_status' => $perStatus,
            'per_kategori' => $perKategori,
        ];

        $terbaru = (clone $query)
            ->with(['lokasi', 'kategori', 'petugas'])
            ->latest('tanggal_dibuat')
            ->limit(5)
            ->get();

        return view('dashboard', compact('ringkasan', 'terbaru'));
    }
}
