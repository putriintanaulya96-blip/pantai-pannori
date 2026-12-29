<?php $__env->startSection('judul', 'Laporan'); ?>
<?php $__env->startSection('subjudul', 'Rekap harian, bulanan, tahunan'); ?>

<?php $__env->startSection('konten'); ?>
<section class="card">
    <form method="GET" action="<?php echo e(route('laporan.index')); ?>" class="filter">
        <div class="field">
            <label for="periode">Periode</label>
            <select id="periode" name="periode">
                <option value="harian" <?php if($periode === 'harian'): echo 'selected'; endif; ?>>Harian</option>
                <option value="bulanan" <?php if($periode === 'bulanan'): echo 'selected'; endif; ?>>Bulanan</option>
                <option value="tahunan" <?php if($periode === 'tahunan'): echo 'selected'; endif; ?>>Tahunan</option>
            </select>
        </div>
        <div class="field" data-periode="harian" <?php if($periode !== 'harian'): ?> hidden <?php endif; ?>>
            <label for="tanggal">Waktu</label>
            <input type="date" id="tanggal" name="tanggal" value="<?php echo e($tanggal); ?>">
        </div>
        <div class="field" data-periode="bulanan" <?php if($periode !== 'bulanan'): ?> hidden <?php endif; ?>>
            <label for="bulan">Waktu</label>
            <input type="month" id="bulan" name="bulan" value="<?php echo e($bulan); ?>">
        </div>
        <div class="field" data-periode="tahunan" <?php if($periode !== 'tahunan'): ?> hidden <?php endif; ?>>
            <label for="tahun">Waktu</label>
            <input type="number" id="tahun" name="tahun" min="2000" max="2100" value="<?php echo e($tahun); ?>">
        </div>
        <button type="submit" class="btn">Tampilkan</button>
        <?php if($data->isNotEmpty()): ?>
            <a href="<?php echo e(route('laporan.cetak', ['periode' => $periode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'tahun' => $tahun])); ?>" class="btn btn-biru" style="margin-left:auto">Cetak PDF</a>
        <?php endif; ?>
    </form>
    <?php if($errors->any()): ?>
        <p class="error-text" style="margin-top:10px"><?php echo e($errors->first()); ?></p>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Laporan kunjungan <?php echo e($judul); ?></h2>
            <p>Rekapitulasi data pencatatan tiket masuk gerbang utama Pantai Pannori</p>
        </div>
    </div>

    <?php if($data->isEmpty()): ?>
        <p class="kosong">Tidak ada data kunjungan pada periode ini. Pilih periode lain atau catat kunjungan terlebih dahulu.</p>
    <?php else: ?>
        <div class="ringkas">
            <div><small>Total pengunjung</small><strong><?php echo e(number_format($totalPengunjung, 0, ',', '.')); ?> jiwa</strong></div>
            <div><small>Total retribusi</small><strong><?php echo e(\App\Support\Rupiah::format($totalRetribusi)); ?></strong></div>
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
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($item->tanggal_kunjungan->format('d/m/Y')); ?></td>
                            <td class="angka"><?php echo e(number_format($item->jumlah_pengunjung, 0, ',', '.')); ?></td>
                            <td><?php echo e($item->asal_daerah); ?></td>
                            <td class="angka"><?php echo e(\App\Support\Rupiah::format($item->total_retribusi)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total (<?php echo e($data->count()); ?> transaksi tercatat)</td>
                        <td class="angka"><?php echo e(number_format($totalPengunjung, 0, ',', '.')); ?></td>
                        <td></td>
                        <td class="angka"><?php echo e(\App\Support\Rupiah::format($totalRetribusi)); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pannori-app\resources\views/laporan/index.blade.php ENDPATH**/ ?>