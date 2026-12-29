<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\GaleriWisata;
use App\Models\JenisTiket;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $awal = now()->startOfMonth()->toDateString();
        $akhir = now()->endOfMonth()->toDateString();

        $kunjunganBulanIni = fn () => Kunjungan::whereBetween('tanggal_kunjungan', [$awal, $akhir]);

        // Ringkasan singkat dari database; hanya berupa angka pada kartu pintasan (tanpa grafik).
        $ringkasan = [
            'galeri' => GaleriWisata::count(),
            'fasilitas' => Fasilitas::count(),
            'fasilitas_perlu_perbaikan' => Fasilitas::where('kondisi', '!=', 'baik')->count(),
            'jenis_tiket' => JenisTiket::count(),
            'kunjungan_bulan_ini' => $kunjunganBulanIni()->count(),
            'pengunjung_bulan_ini' => (int) $kunjunganBulanIni()->sum('jumlah_pengunjung'),
            'akun' => User::count(),
        ];

        return view('beranda', compact('ringkasan'));
    }
}
