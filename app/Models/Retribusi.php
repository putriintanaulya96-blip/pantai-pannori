<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retribusi extends Model
{
    protected $table = 'retribusi';

    protected $fillable = ['kunjungan_id', 'jenis_tiket_id', 'jumlah_tiket', 'subtotal'];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function jenisTiket(): BelongsTo
    {
        return $this->belongsTo(JenisTiket::class);
    }
}
