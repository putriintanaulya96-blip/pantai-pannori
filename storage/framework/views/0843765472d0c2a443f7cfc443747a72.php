<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan <?php echo e($judul); ?></title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 0 0 14px; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #e8eef5; }
        .angka { text-align: right; }
        tfoot td { font-weight: bold; background: #f3f6fa; }
        .ringkas { margin-top: 10px; }
        .alat { margin-bottom: 16px; }
        @media print { .alat { display: none; } }
    </style>
</head>
<body>
<?php if(! empty($otomatisCetak)): ?>
    <div class="alat">
        <button onclick="window.print()">Cetak / simpan sebagai PDF</button>
        <a href="<?php echo e(route('laporan.index', ['periode' => $periode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'tahun' => $tahun])); ?>">Kembali</a>
    </div>
<?php endif; ?>

<h1>Laporan Kunjungan Pantai Pannori</h1>
<h2>Periode <?php echo e($judul); ?></h2>

<div class="ringkas">
    Total pengunjung: <strong><?php echo e(number_format($totalPengunjung, 0, ',', '.')); ?> jiwa</strong><br>
    Total retribusi: <strong><?php echo e(\App\Support\Rupiah::format($totalRetribusi)); ?></strong>
</div>

<table>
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
        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($item->tanggal_kunjungan->format('d/m/Y')); ?></td>
                <td class="angka"><?php echo e(number_format($item->jumlah_pengunjung, 0, ',', '.')); ?></td>
                <td><?php echo e($item->asal_daerah); ?></td>
                <td class="angka"><?php echo e(\App\Support\Rupiah::format($item->total_retribusi)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">Tidak ada data kunjungan pada periode ini.</td></tr>
        <?php endif; ?>
    </tbody>
    <?php if($data->isNotEmpty()): ?>
        <tfoot>
            <tr>
                <td colspan="2">Total (<?php echo e($data->count()); ?> transaksi)</td>
                <td class="angka"><?php echo e(number_format($totalPengunjung, 0, ',', '.')); ?></td>
                <td></td>
                <td class="angka"><?php echo e(\App\Support\Rupiah::format($totalRetribusi)); ?></td>
            </tr>
        </tfoot>
    <?php endif; ?>
</table>

<p style="margin-top:16px;color:#555">Dicetak pada <?php echo e(now()->translatedFormat('j F Y H:i')); ?> WITA</p>

<?php if(! empty($otomatisCetak)): ?>
    <script>window.onload = function () { window.print(); };</script>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\laragon\www\pannori-app\resources\views/laporan/pdf.blade.php ENDPATH**/ ?>