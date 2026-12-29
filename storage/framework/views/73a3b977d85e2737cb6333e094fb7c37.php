<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('judul', 'Beranda'); ?> - Pantai Pannori</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="app">
    <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main">
        <header class="topbar">
            <div>
                <h1><?php echo $__env->yieldContent('judul', 'Beranda'); ?></h1>
                <p><?php echo $__env->yieldContent('subjudul'); ?></p>
            </div>
            <div class="topbar-user">
                <span class="role-pill"><?php echo e(auth()->user()->role); ?></span>
                <span class="avatar" aria-hidden="true"><?php echo e(strtoupper(mb_substr(auth()->user()->name, 0, 2))); ?></span>
                <span class="user-text">
                    <strong><?php echo e(auth()->user()->name); ?></strong>
                    <small><?php echo e(auth()->user()->isAdmin() ? 'Administrator' : 'Petugas loket'); ?></small>
                </span>
            </div>
        </header>

        <main class="page">
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('konten'); ?>
        </main>

        <footer class="footer">&copy; <?php echo e(date('Y')); ?> Kawasan Wisata Pantai Pannori, Kabupaten Luwu</footer>
    </div>
</div>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('skrip'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>