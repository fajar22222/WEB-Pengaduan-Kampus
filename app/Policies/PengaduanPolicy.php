<?php

namespace App\Policies;

use App\Models\Pengaduan;
use App\Models\Pengguna;

class PengaduanPolicy
{
    public function view(Pengguna $user, Pengaduan $pengaduan): bool
    {
        if ($user->adalahAdmin()) {
            return true;
        }

        if ($user->adalahPelapor()) {
            return $pengaduan->id_pengguna === $user->id_pengguna;
        }

        if ($user->adalahPetugas()) {
            return $pengaduan->id_petugas === $user->id_pengguna;
        }

        return false;
    }

    public function verifikasi(Pengguna $user, Pengaduan $pengaduan): bool
    {
        return $user->adalahAdmin();
    }

    public function disposisi(Pengguna $user, Pengaduan $pengaduan): bool
    {
        return $user->adalahAdmin();
    }

    public function selesaikan(Pengguna $user, Pengaduan $pengaduan): bool
    {
        return $user->adalahPetugas()
            && $pengaduan->id_petugas === $user->id_pengguna;
    }
}
