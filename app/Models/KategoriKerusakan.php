<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKerusakan extends Model
{
    use HasFactory;

    protected $table = 'kategori_kerusakan';

    protected $primaryKey = 'id_kategori';

    public const CREATED_AT = 'tanggal_dibuat';

    public const UPDATED_AT = null;

    protected $fillable = [
        'nama_kategori',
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
        return $this->hasMany(Pengaduan::class, 'id_kategori', 'id_kategori');
    }
}
