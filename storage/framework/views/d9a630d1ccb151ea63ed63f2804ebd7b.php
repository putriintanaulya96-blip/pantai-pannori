<?php $__env->startSection('judul', 'Akun pengguna'); ?>
<?php $__env->startSection('subjudul', 'Kelola akun admin dan petugas'); ?>

<?php $__env->startSection('konten'); ?>
<section class="card">
    <div class="toolbar" style="justify-content:flex-end">
        <a href="<?php echo e(route('users.create')); ?>" class="btn">+ Tambah akun</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $akun): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><strong><?php echo e($akun->name); ?></strong></td>
                        <td><?php echo e($akun->email); ?></td>
                        <td><span class="badge badge-<?php echo e($akun->role); ?>"><?php echo e(ucfirst($akun->role)); ?></span></td>
                        <td>
                            <div class="aksi">
                                <a href="<?php echo e(route('users.edit', $akun)); ?>" class="link-aksi">Ubah</a>
                                <?php if($akun->id === auth()->id()): ?>
                                    <span style="color:var(--muted)">Akun yang dipakai</span>
                                <?php else: ?>
                                    <form method="POST" action="<?php echo e(route('users.destroy', $akun)); ?>" data-konfirmasi="Hapus akun &quot;<?php echo e($akun->name); ?>&quot;?">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="link-aksi bahaya">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/users/index.blade.php ENDPATH**/ ?>