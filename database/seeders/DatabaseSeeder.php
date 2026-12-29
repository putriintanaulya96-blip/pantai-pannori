<?php

namespace Database\Seeders;

use App\Http\Controllers\RetribusiController;
use App\Models\Fasilitas;
use App\Models\JenisTiket;
use App\Models\Kunjungan;
use App\Models\ObjekWisata;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data dummy untuk demonstrasi (bukan data resmi Pantai Pannori).
     * Akun demo: admin@pannori.id dan petugas@pannori.id, kata sandi: password
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@pannori.id'],
            ['name' => 'Admin Pannori', 'password' => 'password', 'role' => 'admin']
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@pannori.id'],
            ['name' => 'Petugas Loket', 'password' => 'password', 'role' => 'petugas']
        );

        $wisata = ObjekWisata::utama();

        if ($wisata->fasilitas()->count() === 0) {
            $wisata->fasilitas()->createMany([
                ['nama_fasilitas' => 'Toilet', 'kondisi' => 'baik', 'jumlah' => 4, 'keterangan' => 'Umum'],
                ['nama_fasilitas' => 'Musala', 'kondisi' => 'baik', 'jumlah' => 1, 'keterangan' => 'Dekat parkir'],
                ['nama_fasilitas' => 'Gazebo', 'kondisi' => 'rusak ringan', 'jumlah' => 6, 'keterangan' => 'Tepi pantai'],
                ['nama_fasilitas' => 'Area parkir', 'kondisi' => 'baik', 'jumlah' => 1, 'keterangan' => null],
                ['nama_fasilitas' => 'Warung', 'kondisi' => 'baik', 'jumlah' => 3, 'keterangan' => 'Sisi timur'],
            ]);
        }

        if (JenisTiket::count() === 0) {
            JenisTiket::insert([
                ['nama_tiket' => 'Tiket masuk', 'tarif' => 10000, 'created_at' => now(), 'updated_at' => now()],
                ['nama_tiket' => 'Parkir motor', 'tarif' => 2000, 'created_at' => now(), 'updated_at' => now()],
                ['nama_tiket' => 'Parkir mobil', 'tarif' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Kunjungan::count() === 0) {
            $masuk = JenisTiket::where('nama_tiket', 'Tiket masuk')->first();
            $motor = JenisTiket::where('nama_tiket', 'Parkir motor')->first();
            $mobil = JenisTiket::where('nama_tiket', 'Parkir mobil')->first();
            $retribusi = app(RetribusiController::class);

            // [selisih hari dari hari ini, jumlah pengunjung, asal daerah, jumlah parkir motor, jumlah parkir mobil]
            $contoh = [
                [7, 58, 'Kab. Luwu', 20, 4],
                [6, 42, 'Kota Palopo', 14, 6],
                [5, 35, 'Luwu Utara', 10, 3],
                [4, 12, 'Makassar', 0, 4],
                [3, 20, 'Kab. Luwu', 8, 0],
                [2, 64, 'Kab. Luwu', 25, 7],
                [1, 47, 'Kota Palopo', 16, 5],
                [0, 31, 'Luwu Timur', 12, 2],
            ];

            foreach ($contoh as [$selisih, $orang, $asal, $jmlMotor, $jmlMobil]) {
                $kunjungan = Kunjungan::create([
                    'objek_wisata_id' => $wisata->id,
                    'user_id' => $selisih % 2 === 0 ? $petugas->id : $admin->id,
                    'tanggal_kunjungan' => now()->subDays($selisih)->toDateString(),
                    'jumlah_pengunjung' => $orang,
                    'asal_daerah' => $asal,
                    'total_retribusi' => 0,
                ]);

                $tiket = [['jenis_tiket_id' => $masuk->id, 'jumlah_tiket' => $orang]];
                if ($jmlMotor > 0) {
                    $tiket[] = ['jenis_tiket_id' => $motor->id, 'jumlah_tiket' => $jmlMotor];
                }
                if ($jmlMobil > 0) {
                    $tiket[] = ['jenis_tiket_id' => $mobil->id, 'jumlah_tiket' => $jmlMobil];
                }

                $retribusi->simpan($kunjungan, $tiket);
            }
        }
    }
}
