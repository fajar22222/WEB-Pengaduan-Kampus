<?php

namespace App\Enums;

enum Peran: string
{
    case Mahasiswa = 'mahasiswa';
    case Dosen = 'dosen';
    case Admin = 'admin';
    case Petugas = 'petugas';

    public function label(): string
    {
        return match ($this) {
            self::Mahasiswa => 'Mahasiswa',
            self::Dosen => 'Dosen',
            self::Admin => 'Admin Sarpras',
            self::Petugas => 'Petugas',
        };
    }

    /** @return array<int, self> */
    public static function pelapor(): array
    {
        return [self::Mahasiswa, self::Dosen];
    }

    public function adalahPelapor(): bool
    {
        return in_array($this, self::pelapor(), true);
    }
}
