<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fasilitas extends Model
{
    public const KONDISI = ['baik', 'rusak ringan', 'rusak berat'];

    protected $table = 'fasilitas';

    protected $fillable = ['objek_wisata_id', 'nama_fasilitas', 'kondisi', 'jumlah', 'keterangan'];

    public function objekWisata(): BelongsTo
    {
        return $this->belongsTo(ObjekWisata::class);
    }
}
