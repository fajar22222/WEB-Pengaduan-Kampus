<?php

namespace App\Models;

use App\Enums\StatusPengaduan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    protected $primaryKey = 'id_pengaduan';

    public const CREATED_AT = 'tanggal_dibuat';

    public const UPDATED_AT = 'tanggal_diperbarui';

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'id_lokasi',
        'id_petugas',
        'judul',
        'deskripsi',
        'status',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPengaduan::class,
            'tanggal_dibuat' => 'datetime',
            'tanggal_diperbarui' => 'datetime',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas', 'id_pengguna');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKerusakan::class, 'id_kategori', 'id_kategori');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPengaduan::class, 'id_pengaduan', 'id_pengaduan')
            ->orderBy('tanggal_perubahan')
            ->orderBy('id_riwayat');
    }

    public function getNomorTiketAttribute(): string
    {
        $tahun = $this->tanggal_dibuat?->format('Y') ?? now()->format('Y');

        return 'PGD-'.$tahun.'-'.str_pad((string) $this->id_pengaduan, 4, '0', STR_PAD_LEFT);
    }
}
