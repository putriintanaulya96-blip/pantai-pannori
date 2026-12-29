# Aplikasi Pantai Pannori (WBF Tahap 03)

Sistem informasi pengelolaan data wisata, fasilitas, dan pengunjung di Pantai Pannori,
dibangun dengan Laravel 13 mengikuti rancangan dokumen WBF Tahap 02.
Folder ini adalah **lapisan kode** yang ditimpakan ke proyek Laravel 13 baru.

## Persyaratan
- PHP 8.3 atau lebih baru (cek dengan `php -v`), Composer, MySQL (XAMPP/Laragon)
- Ekstensi PHP aktif: mbstring, openssl, pdo_mysql, fileinfo, gd (untuk PDF)

## Langkah instalasi
1. Buat proyek Laravel baru:
   ```
   composer create-project laravel/laravel pantai-pannori
   cd pantai-pannori
   php artisan --version      (harus Laravel 13.x)
   ```
2. Salin seluruh isi folder ini ke dalam folder proyek tadi, pilih **Replace/Timpa** bila diminta
   (menimpa `routes/web.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
   dan `database/seeders/DatabaseSeeder.php`).
3. Buat database kosong `pantai_pannori` di phpMyAdmin, lalu ubah `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pantai_pannori
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. (Disarankan) pasang paket PDF agar tombol Cetak PDF langsung mengunduh file:
   ```
   composer require barryvdh/laravel-dompdf
   ```
   Tanpa paket ini, Cetak PDF membuka halaman siap cetak, lalu pilih "Simpan sebagai PDF" di dialog cetak.
5. Jalankan:
   ```
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000

## Akun demo (bukan akun asli)
| Peran   | Email              | Kata sandi |
|---------|--------------------|------------|
| Admin   | admin@pannori.id   | password   |
| Petugas | petugas@pannori.id | password   |

Pada halaman login, pilih peran yang sesuai dengan akun.

## Peta fitur (route - controller - model - tabel)
| Fitur | Route | Controller | Model / tabel | Akses |
|---|---|---|---|---|
| Login, logout | /login, /logout | AuthenticatedSessionController | User / users | Tamu, semua |
| Beranda | /beranda | BerandaController | beberapa tabel (hitungan ringkas) | Admin, Petugas |
| Profil wisata | /wisata | ObjekWisataController | ObjekWisata / objek_wisata | Admin |
| Galeri foto | /galeri | GaleriWisataController | GaleriWisata / galeri_wisata | Admin |
| Fasilitas (CRUD, cari, saring kondisi) | /fasilitas | FasilitasController | Fasilitas / fasilitas | Admin |
| Jenis tiket dan tarif | /jenis-tiket | JenisTiketController | JenisTiket / jenis_tiket | Admin (Petugas hanya lihat) |
| Pengunjung dan retribusi (CRUD, cari) | /kunjungan | KunjunganController + RetribusiController | Kunjungan, Retribusi | Admin, Petugas (hapus: Admin) |
| Laporan harian/bulanan/tahunan, cetak PDF | /laporan, /laporan/cetak | LaporanController | dibaca dari kunjungan | Admin, Petugas |
| Akun pengguna | /users | UserController | User / users | Admin |

Alur contoh (simpan kunjungan):
`POST /kunjungan` -> `KunjunganRequest` (validasi) -> `KunjunganController@store`
-> `RetribusiController@simpan` (hitung subtotal dan total) -> model `Kunjungan`/`Retribusi` -> database
-> redirect ke `kunjungan.index` (view `kunjungan/index.blade.php`).

## Catatan
- Zona waktu WITA dan bahasa Indonesia diatur di `app/Providers/AppServiceProvider.php`;
  pesan validasi ada di `lang/id/validation.php`.
- Jangan unggah file `.env` ke repository publik.
- Koordinat (latitude/longitude) belum diisi pada data demo; isi lewat menu Data wisata.
