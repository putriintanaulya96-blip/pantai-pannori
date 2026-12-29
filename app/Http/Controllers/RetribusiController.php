<?php

namespace App\Http\Controllers;

use App\Models\JenisTiket;
use App\Models\Kunjungan;

/**
 * Kelas pendukung (tanpa route sendiri): menghitung dan menyimpan baris retribusi.
 * Dipanggil dari KunjunganController saat form pencatatan pengunjung disimpan.
 */
class RetribusiController extends Controller
{
    /**
     * @param  array<int, array{jenis_tiket_id: int|string, jumlah_tiket: int|string}>  $tiket
     */
    public function simpan(Kunjungan $kunjungan, array $tiket): void
    {
        $kunjungan->retribusi()->delete();

        $tarif = JenisTiket::whereIn('id', collect($tiket)->pluck('jenis_tiket_id'))->pluck('tarif', 'id');

        $total = 0;

        foreach ($tiket as $item) {
            $subtotal = (float) $tarif[$item['jenis_tiket_id']] * (int) $item['jumlah_tiket'];

            $kunjungan->retribusi()->create([
                'jenis_tiket_id' => $item['jenis_tiket_id'],
                'jumlah_tiket' => $item['jumlah_tiket'],
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        $kunjungan->update(['total_retribusi' => $total]);
    }
}
