<?php $__env->startSection('judul', 'Pengunjung'); ?>
<?php $__env->startSection('subjudul', 'Riwayat kunjungan dan retribusi'); ?>

<?php $__env->startSection('konten'); ?>
<section class="card">
    <div class="toolbar">
        <form method="GET" action="<?php echo e(route('kunjungan.index')); ?>">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari asal daerah..." aria-label="Cari asal daerah">
            <input type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" aria-label="Saring tanggal" style="max-width:190px">
            <button type="submit" class="btn btn-terang">Cari</button>
            <?php if(request('q') || request('tanggal')): ?>
                <a href="<?php echo e(route('kunjungan.index')); ?>" class="btn btn-terang">Atur ulang</a>
            <?php endif; ?>
        </form>
        <a href="<?php echo e(route('kunjungan.create')); ?>" class="btn">+ Catat pengunjung</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th class="angka">Pengunjung</th>
                    <th>Asal daerah</th>
                    <th class="angka">Retribusi</th>
                    <th>Pencatat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kunjungan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($kunjungan->firstItem() + $loop->index); ?></td>
                        <td><?php echo e($item->tanggal_kunjungan->format('d/m/Y')); ?></td>
                        <td class="angka"><?php echo e(number_format($item->jumlah_pengunjung, 0, ',', '.')); ?></td>
                        <td><?php echo e($item->asal_daerah); ?></td>
                        <td class="angka"><?php echo e(\App\Support\Rupiah::format($item->total_retribusi)); ?></td>
                        <td><?php echo e($item->user->name); ?></td>
                        <td>
                            <div class="aksi">
                                <a href="<?php echo e(route('kunjungan.show', $item)); ?>" class="link-aksi">Lihat</a>
                                <a href="<?php echo e(route('kunjungan.edit', $item)); ?>" class="link-aksi">Ubah</a>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <form method="POST" action="<?php echo e(route('kunjungan.destroy', $item)); ?>" data-konfirmasi="Hapus data kunjungan tanggal <?php echo e($item->tanggal_kunjungan->format('d/m/Y')); ?>?">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="link-aksi bahaya">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="kosong">Belum ada data kunjungan yang cocok. Pilih Catat pengunjung untuk menambah data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($kunjungan->links('partials.pagination')); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/kunjungan/index.blade.php ENDPATH**/ ?>