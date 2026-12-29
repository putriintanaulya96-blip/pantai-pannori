<?php $__env->startSection('judul', 'Beranda'); ?>
<?php $__env->startSection('subjudul', 'Pintasan menu pengelolaan'); ?>

<?php $__env->startSection('konten'); ?>
<?php
    $r = $ringkasan;
    $kartu = [
        ['rute' => 'wisata.index', 'judul' => 'Data wisata', 'deskripsi' => 'Profil, koordinat, dan galeri foto', 'info' => $r['galeri'].' foto di galeri', 'tombol' => 'Buka data', 'ikon' => 'pin', 'admin' => true],
        ['rute' => 'fasilitas.index', 'judul' => 'Fasilitas', 'deskripsi' => 'Sarana dan kondisinya', 'info' => $r['fasilitas'].' fasilitas, '.$r['fasilitas_perlu_perbaikan'].' perlu perbaikan', 'tombol' => 'Buka fasilitas', 'ikon' => 'gedung', 'admin' => true],
        ['rute' => 'kunjungan.index', 'judul' => 'Pengunjung', 'deskripsi' => 'Catat kunjungan dan tiket', 'info' => number_format($r['pengunjung_bulan_ini'], 0, ',', '.').' pengunjung bulan ini', 'tombol' => 'Buka pengunjung', 'ikon' => 'orang', 'admin' => false],
        ['rute' => 'jenis-tiket.index', 'judul' => 'Tiket dan retribusi', 'deskripsi' => auth()->user()->isAdmin() ? 'Jenis tiket dan tarif' : 'Lihat tarif tiket', 'info' => $r['jenis_tiket'].' jenis tiket', 'tombol' => 'Buka tiket', 'ikon' => 'tiket', 'admin' => false],
        ['rute' => 'laporan.index', 'judul' => 'Laporan', 'deskripsi' => 'Rekap harian, bulanan, tahunan', 'info' => $r['kunjungan_bulan_ini'].' catatan kunjungan bulan ini', 'tombol' => 'Buka laporan', 'ikon' => 'laporan', 'admin' => false],
        ['rute' => 'users.index', 'judul' => 'Akun pengguna', 'deskripsi' => 'Kelola akun admin dan petugas', 'info' => $r['akun'].' akun terdaftar', 'tombol' => 'Buka akun', 'ikon' => 'akun', 'admin' => true],
    ];
?>

<p class="sapaan">Selamat datang, <?php echo e(auth()->user()->name); ?>. Pilih menu pengelolaan di bawah ini.</p>

<div class="pintasan">
    <?php $__currentLoopData = $kartu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(! $k['admin'] || auth()->user()->isAdmin()): ?>
            <section class="kartu-pintasan">
                <span class="ikon-kotak"><?php echo $__env->make('partials.ikon', ['nama' => $k['ikon']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                <h3><?php echo e($k['judul']); ?></h3>
                <p><?php echo e($k['deskripsi']); ?></p>
                <p class="info"><?php echo e($k['info']); ?></p>
                <a href="<?php echo e(route($k['rute'])); ?>" class="btn"><?php echo e($k['tombol']); ?></a>
            </section>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/beranda.blade.php ENDPATH**/ ?>