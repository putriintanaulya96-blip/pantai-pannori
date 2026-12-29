<?php
    $pengguna = auth()->user();
    $menu = [
        ['rute' => 'beranda', 'pola' => 'beranda', 'label' => 'Beranda', 'ikon' => 'home', 'admin' => false],
        ['rute' => 'wisata.index', 'pola' => 'wisata.*', 'label' => 'Data wisata', 'ikon' => 'pin', 'admin' => true],
        ['rute' => 'fasilitas.index', 'pola' => 'fasilitas.*', 'label' => 'Fasilitas', 'ikon' => 'gedung', 'admin' => true],
        ['rute' => 'kunjungan.index', 'pola' => 'kunjungan.*', 'label' => 'Pengunjung', 'ikon' => 'orang', 'admin' => false],
        ['rute' => 'jenis-tiket.index', 'pola' => 'jenis-tiket.*', 'label' => 'Tiket dan retribusi', 'ikon' => 'tiket', 'admin' => false],
        ['rute' => 'laporan.index', 'pola' => 'laporan.*', 'label' => 'Laporan', 'ikon' => 'laporan', 'admin' => false],
        ['rute' => 'users.index', 'pola' => 'users.*', 'label' => 'Akun pengguna', 'ikon' => 'akun', 'admin' => true],
    ];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
        <a href="<?php echo e(route('beranda')); ?>" class="brand">
            <span class="brand-logo"><?php echo $__env->make('partials.ikon', ['nama' => 'ombak'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <span>
                <strong>Pantai Pannori</strong>
                <small>Portal <?php echo e($pengguna->isAdmin() ? 'admin' : 'petugas'); ?></small>
            </span>
        </a>
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar-nav">
            <?php echo $__env->make('partials.ikon', ['nama' => 'menu'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </button>
    </div>
    <span class="chip-kab">Kab. Luwu - Disparbud</span>

    <nav class="nav" id="sidebar-nav" aria-label="Menu utama">
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(! $m['admin'] || $pengguna->isAdmin()): ?>
                <a href="<?php echo e(route($m['rute'])); ?>" class="<?php echo e(request()->routeIs($m['pola']) ? 'active' : ''); ?>" <?php if(request()->routeIs($m['pola'])): ?> aria-current="page" <?php endif; ?>>
                    <?php echo $__env->make('partials.ikon', ['nama' => $m['ikon']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo e($m['label']); ?>

                </a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="keluar">
                <?php echo $__env->make('partials.ikon', ['nama' => 'keluar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                Keluar
            </button>
        </form>
    </nav>
</aside>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>