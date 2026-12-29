<?php $__env->startSection('judul', $kunjungan ? 'Ubah kunjungan' : 'Pengunjung'); ?>
<?php $__env->startSection('subjudul', $kunjungan ? 'Perbarui data kunjungan dan tiket' : 'Catat kunjungan dan tiket masuk wisatawan secara langsung'); ?>

<?php $__env->startSection('konten'); ?>
<?php
    $baris = old('tiket', $kunjungan
        ? $kunjungan->retribusi->map(fn ($r) => ['jenis_tiket_id' => $r->jenis_tiket_id, 'jumlah_tiket' => $r->jumlah_tiket])->values()->all()
        : [['jenis_tiket_id' => '', 'jumlah_tiket' => 1]]);
    $berikutnya = count($baris) ? max(array_keys($baris)) + 1 : 0;
    $galatTiket = collect(array_merge($errors->get('tiket'), $errors->get('tiket.*')))->flatten()->unique();
?>

<div class="dua-kolom">
    <section class="card">
        <div class="card-head">
            <div>
                <h2><?php echo e($kunjungan ? 'Ubah data pengunjung' : 'Pencatatan data pengunjung'); ?></h2>
                <p>Isian bertanda * wajib diisi.</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e($kunjungan ? route('kunjungan.update', $kunjungan) : route('kunjungan.store')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <?php if($kunjungan): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            <div class="grid-form" style="grid-template-columns:1fr">
                <div class="field <?php $__errorArgs = ['tanggal_kunjungan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="tanggal_kunjungan">Tanggal kunjungan <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="<?php echo e(old('tanggal_kunjungan', $kunjungan?->tanggal_kunjungan?->format('Y-m-d') ?? now()->format('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['tanggal_kunjungan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field <?php $__errorArgs = ['jumlah_pengunjung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="jumlah_pengunjung">Jumlah pengunjung <span class="wajib">*</span></label>
                    <input type="number" id="jumlah_pengunjung" name="jumlah_pengunjung" min="1" value="<?php echo e(old('jumlah_pengunjung', $kunjungan?->jumlah_pengunjung)); ?>" placeholder="0" required>
                    <?php $__errorArgs = ['jumlah_pengunjung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field <?php $__errorArgs = ['asal_daerah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="asal_daerah">Asal daerah <span class="wajib">*</span></label>
                    <input type="text" id="asal_daerah" name="asal_daerah" value="<?php echo e(old('asal_daerah', $kunjungan?->asal_daerah)); ?>" placeholder="Contoh: Kabupaten Luwu" required>
                    <?php $__errorArgs = ['asal_daerah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="field <?php if($galatTiket->isNotEmpty()): ?> salah <?php endif; ?>">
                    <label>Tiket dibeli <span class="wajib">*</span></label>

                    <?php if($jenisTiket->isEmpty()): ?>
                        <p class="error-text">Belum ada jenis tiket. Minta Admin menambahkan jenis tiket terlebih dahulu.</p>
                    <?php endif; ?>

                    <div id="tiket-rows" data-next="<?php echo e($berikutnya); ?>">
                        <?php $__currentLoopData = $baris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('kunjungan._baris', ['i' => $i, 'row' => $row, 'jenisTiket' => $jenisTiket], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <template id="tiket-template">
                        <?php echo $__env->make('kunjungan._baris', ['i' => '__INDEX__', 'row' => ['jenis_tiket_id' => '', 'jumlah_tiket' => 1], 'jenisTiket' => $jenisTiket], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </template>

                    <div>
                        <button type="button" id="tambah-tiket" class="link-aksi">+ Tambah jenis tiket</button>
                    </div>

                    <?php $__currentLoopData = $galatTiket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="error-text"><?php echo e($pesan); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="total-box">
                <div>
                    <small>Kalkulasi otomatis</small>
                    <span>Total retribusi</span>
                </div>
                <strong id="total-retribusi">Rp 0</strong>
            </div>

            <div class="form-aksi">
                <a href="<?php echo e(route('kunjungan.index')); ?>" class="btn btn-terang">Batal</a>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Riwayat kunjungan</h2>
                <p>Catatan terbaru</p>
            </div>
            <a href="<?php echo e(route('kunjungan.index')); ?>" class="link-aksi">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="angka">Orang</th>
                        <th>Asal daerah</th>
                        <th class="angka">Retribusi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($item->tanggal_kunjungan->format('d/m/Y')); ?></td>
                            <td class="angka"><?php echo e($item->jumlah_pengunjung); ?></td>
                            <td><?php echo e($item->asal_daerah); ?></td>
                            <td class="angka"><?php echo e(\App\Support\Rupiah::format($item->total_retribusi)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="kosong">Belum ada riwayat kunjungan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/kunjungan/form.blade.php ENDPATH**/ ?>