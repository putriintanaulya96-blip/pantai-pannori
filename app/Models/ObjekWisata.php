<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObjekWisata extends Model
{
    protected $table = 'objek_wisata';

    protected $fillable = [
        'nama_wisata', 'deskripsi', 'alamat', 'latitude', 'longitude', 'jam_operasional',
    ];

    /** Sistem hanya mengelola satu objek wisata (Pantai Pannori). */
    public static function utama(): self
    {
        return static::query()->first() ?? static::create([
            'nama_wisata' => 'Pantai Pannori',
            'deskripsi' => 'Destinasi wisata pantai di Desa Temboe, Kecamatan Larompong Selatan, Kabupaten Luwu.',
            'alamat' => 'Desa Temboe, Larompong Selatan, Kab. Luwu',
            'jam_operasional' => '06.00 - 18.00 WITA',
        ]);
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(GaleriWisata::class);
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class);
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}
