<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'objek_wisata_id', 'user_id', 'tanggal_kunjungan',
        'jumlah_pengunjung', 'asal_daerah', 'total_retribusi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function objekWisata(): BelongsTo
    {
        return $this->belongsTo(ObjekWisata::class);
    }

    /** Petugas/Admin yang mencatat kunjungan. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Satu kunjungan memiliki banyak baris retribusi. */
    public function retribusi(): HasMany
    {
        return $this->hasMany(Retribusi::class);
    }
}
