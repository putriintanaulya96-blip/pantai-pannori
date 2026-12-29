<?php if($paginator->hasPages()): ?>
    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">
        <?php if($paginator->onFirstPage()): ?>
            <span class="disabled">Sebelumnya</span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">Sebelumnya</a>
        <?php endif; ?>

        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <span class="disabled"><?php echo e($element); ?></span>
            <?php endif; ?>
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $halaman => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($halaman == $paginator->currentPage()): ?>
                        <span class="current" aria-current="page"><?php echo e($halaman); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"><?php echo e($halaman); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">Berikutnya</a>
        <?php else: ?>
            <span class="disabled">Berikutnya</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/partials/pagination.blade.php ENDPATH**/ ?>