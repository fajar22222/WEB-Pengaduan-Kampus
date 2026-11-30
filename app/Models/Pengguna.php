<?php

namespace App\Models;

use App\Enums\Peran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public const CREATED_AT = 'tanggal_dibuat';

    public const UPDATED_AT = null;

    protected $rememberTokenName = null;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'nomor_induk',
        'peran',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'peran' => Peran::class,
            'password' => 'hashed',
            'tanggal_dibuat' => 'datetime',
        ];
    }

    public function pengaduanDiajukan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_pengguna', 'id_pengguna');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_petugas', 'id_pengguna');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPengaduan::class, 'id_pengguna', 'id_pengguna');
    }

    public function labelPeran(): string
    {
        return $this->peran->label();
    }

    public function adalahAdmin(): bool
    {
        return $this->peran === Peran::Admin;
    }

    public function adalahPetugas(): bool
    {
        return $this->peran === Peran::Petugas;
    }

    public function adalahPelapor(): bool
    {
        return $this->peran->adalahPelapor();
    }
}
