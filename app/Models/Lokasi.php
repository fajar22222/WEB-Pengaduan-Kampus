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

    public $timestamps = false;

    protected $fillable = [
        'nama_gedung',
        'lantai_gedung',
        'nama_ruangan',
        'deskripsi',
    ];

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_lokasi', 'id_lokasi');
    }

    public function label(): string
    {
        $lantai = trim((string) $this->lantai_gedung);
        $ruangan = trim((string) $this->nama_ruangan);
        $manual = ($lantai === '' || $lantai === '-')
            && ($ruangan === '' || $ruangan === '-');

        if ($manual) {
            return $this->nama_gedung;
        }

        return "{$this->nama_gedung} - Lantai {$this->lantai_gedung} - {$this->nama_ruangan}";
    }
}
