<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';

    protected $primaryKey = 'id_lokasi';

    public const CREATED_AT = 'tanggal_dibuat';

    public const UPDATED_AT = null;

    protected $fillable = [
        'nama_gedung',
        'lantai_gedung',
        'nama_ruangan',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibuat' => 'datetime',
        ];
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_lokasi', 'id_lokasi');
    }

    public function label(): string
    {
        return "{$this->nama_gedung} - Lantai {$this->lantai_gedung} - {$this->nama_ruangan}";
    }
}
