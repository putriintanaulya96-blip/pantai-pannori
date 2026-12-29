<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriWisata extends Model
{
    protected $table = 'galeri_wisata';

    protected $fillable = ['objek_wisata_id', 'judul_foto', 'file_foto'];

    public function objekWisata(): BelongsTo
    {
        return $this->belongsTo(ObjekWisata::class);
    }
}
