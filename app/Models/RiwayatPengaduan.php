<?php

namespace App\Models;

use App\Enums\StatusPengaduan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengaduan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pengaduan';

    protected $primaryKey = 'id_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'id_pengaduan',
        'id_pengguna',
        'status_sebelumnya',
        'status_baru',
        'catatan',
        'tanggal_perubahan',
    ];

    protected function casts(): array
    {
        return [
            'status_sebelumnya' => StatusPengaduan::class,
            'status_baru' => StatusPengaduan::class,
            'tanggal_perubahan' => 'datetime',
        ];
    }

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
