<?php

namespace App\Enums;

enum StatusPengaduan: string
{
    case Menunggu = 'Menunggu';
    case Diverifikasi = 'Diverifikasi';
    case Ditolak = 'Ditolak';
    case Diproses = 'Diproses';
    case Selesai = 'Selesai';

    public function label(): string
    {
        return $this->value;
    }

    public function kelasBadge(): string
    {
        return strtolower($this->value);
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
