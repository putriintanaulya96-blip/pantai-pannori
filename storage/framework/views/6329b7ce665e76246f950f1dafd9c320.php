<div class="tiket-row">
    <select name="tiket[<?php echo e($i); ?>][jenis_tiket_id]" aria-label="Jenis tiket" required>
        <option value="">Pilih jenis tiket</option>
        <?php $__currentLoopData = $jenisTiket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($jt->id); ?>" data-tarif="<?php echo e((float) $jt->tarif); ?>" <?php if((string) ($row['jenis_tiket_id'] ?? '') === (string) $jt->id): echo 'selected'; endif; ?>><?php echo e($jt->nama_tiket); ?> (<?php echo e(\App\Support\Rupiah::format($jt->tarif)); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <input type="number" name="tiket[<?php echo e($i); ?>][jumlah_tiket]" value="<?php echo e($row['jumlah_tiket'] ?? 1); ?>" min="1" aria-label="Jumlah tiket" required>
    <button type="button" class="hapus-tiket" aria-label="Hapus baris tiket">&times;</button>
</div>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/kunjungan/_baris.blade.php ENDPATH**/ ?>