<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisTiket extends Model
{
    protected $table = 'jenis_tiket';

    protected $fillable = ['nama_tiket', 'tarif'];

    /** Satu jenis tiket dipakai pada banyak baris retribusi. */
    public function retribusi(): HasMany
    {
        return $this->hasMany(Retribusi::class);
    }
}
