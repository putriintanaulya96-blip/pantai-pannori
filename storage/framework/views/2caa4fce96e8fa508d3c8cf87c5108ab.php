<?php $__env->startSection('judul', 'Fasilitas'); ?>
<?php $__env->startSection('subjudul', 'Sarana dan kondisinya'); ?>

<?php $__env->startSection('konten'); ?>
<section class="card">
    <div class="toolbar">
        <form method="GET" action="<?php echo e(route('fasilitas.index')); ?>">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari fasilitas..." aria-label="Cari fasilitas">
            <select name="kondisi" aria-label="Saring kondisi">
                <option value="">Semua kondisi</option>
                <?php $__currentLoopData = \App\Models\Fasilitas::KONDISI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kondisi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kondisi); ?>" <?php if(request('kondisi') === $kondisi): echo 'selected'; endif; ?>><?php echo e(ucfirst($kondisi)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn btn-terang">Cari</button>
            <?php if(request('q') || request('kondisi')): ?>
                <a href="<?php echo e(route('fasilitas.index')); ?>" class="btn btn-terang">Atur ulang</a>
            <?php endif; ?>
        </form>
        <a href="<?php echo e(route('fasilitas.create')); ?>" class="btn">+ Tambah fasilitas</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Fasilitas</th>
                    <th>Kondisi</th>
                    <th class="angka">Jumlah</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $fasilitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($fasilitas->firstItem() + $loop->index); ?></td>
                        <td><strong><?php echo e($item->nama_fasilitas); ?></strong></td>
                        <td><span class="badge badge-<?php echo e(str_replace(' ', '-', $item->kondisi)); ?>"><?php echo e($item->kondisi); ?></span></td>
                        <td class="angka"><?php echo e($item->jumlah); ?></td>
                        <td><?php echo e($item->keterangan ?: '-'); ?></td>
                        <td>
                            <div class="aksi">
                                <a href="<?php echo e(route('fasilitas.edit', $item)); ?>" class="link-aksi">Ubah</a>
                                <form method="POST" action="<?php echo e(route('fasilitas.destroy', $item)); ?>" data-konfirmasi="Hapus fasilitas &quot;<?php echo e($item->nama_fasilitas); ?>&quot;?">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="link-aksi bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="kosong">Tidak ada fasilitas yang cocok. Ubah kata kunci atau tambah fasilitas baru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($fasilitas->links('partials.pagination')); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/fasilitas/index.blade.php ENDPATH**/ ?>