<?php

namespace App\Enums;

enum StatusPengaduan: string
{
    case Menunggu = 'menunggu';
    case Diverifikasi = 'diverifikasi';
    case Ditolak = 'ditolak';
    case Diproses = 'diproses';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Diverifikasi => 'Diverifikasi',
            self::Ditolak => 'Ditolak',
            self::Diproses => 'Diproses',
            self::Selesai => 'Selesai',
        };
    }

    public function kelasBadge(): string
    {
        return $this->value;
    }

    public function final(): bool
    {
        return in_array($this, [self::Ditolak, self::Selesai], true);
    }

    /** @return array<string, string> */
    public static function peta(): array
    {
        $peta = [];
        foreach (self::cases() as $status) {
            $peta[$status->value] = $status->label();
        }

        return $peta;
    }
}
