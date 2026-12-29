<?php $__env->startSection('judul', 'Detail kunjungan'); ?>
<?php $__env->startSection('subjudul', 'Rincian pengunjung dan retribusi'); ?>

<?php $__env->startSection('konten'); ?>
<section class="card">
    <dl class="detail">
        <dt>Tanggal kunjungan</dt>
        <dd><?php echo e($kunjungan->tanggal_kunjungan->translatedFormat('j F Y')); ?></dd>
        <dt>Jumlah pengunjung</dt>
        <dd><?php echo e(number_format($kunjungan->jumlah_pengunjung, 0, ',', '.')); ?> orang</dd>
        <dt>Asal daerah</dt>
        <dd><?php echo e($kunjungan->asal_daerah); ?></dd>
        <dt>Dicatat oleh</dt>
        <dd><?php echo e($kunjungan->user->name); ?></dd>
    </dl>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Jenis tiket</th>
                    <th class="angka">Tarif</th>
                    <th class="angka">Jumlah</th>
                    <th class="angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $kunjungan->retribusi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($baris->jenisTiket->nama_tiket); ?></td>
                        <td class="angka"><?php echo e(\App\Support\Rupiah::format($baris->jenisTiket->tarif)); ?></td>
                        <td class="angka"><?php echo e($baris->jumlah_tiket); ?></td>
                        <td class="angka"><?php echo e(\App\Support\Rupiah::format($baris->subtotal)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Total retribusi</td>
                    <td class="angka"><?php echo e(\App\Support\Rupiah::format($kunjungan->total_retribusi)); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="form-aksi">
        <a href="<?php echo e(route('kunjungan.index')); ?>" class="btn btn-terang">Kembali</a>
        <a href="<?php echo e(route('kunjungan.edit', $kunjungan)); ?>" class="btn">Ubah data</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/kunjungan/show.blade.php ENDPATH**/ ?>