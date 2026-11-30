<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPengaduan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $query = RiwayatPengaduan::with(['pengguna', 'pengaduan']);

        if ($request->filled('id_pengaduan')) {
            $query->where('id_pengaduan', $request->id_pengaduan);
        }

        if ($request->filled('q')) {
            $query->where('catatan', 'like', '%'.trim($request->q).'%');
        }

        $riwayat = $query->latest('tanggal_perubahan')
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit.index', compact('riwayat'));
    }
}
