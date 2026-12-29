<?php if(session('sukses')): ?>
    <div class="alert alert-sukses" role="status"><?php echo e(session('sukses')); ?></div>
<?php endif; ?>
<?php if(session('gagal')): ?>
    <div class="alert alert-gagal" role="alert"><?php echo e(session('gagal')); ?></div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/partials/flash.blade.php ENDPATH**/ ?>