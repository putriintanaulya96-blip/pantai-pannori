<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan {{ $judul }}</title>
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
@if (! empty($otomatisCetak))
    <div class="alat">
        <button onclick="window.print()">Cetak / simpan sebagai PDF</button>
        <a href="{{ route('laporan.index', ['periode' => $periode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'tahun' => $tahun]) }}">Kembali</a>
    </div>
@endif

<h1>Laporan Kunjungan Pantai Pannori</h1>
<h2>Periode {{ $judul }}</h2>

<div class="ringkas">
    Total pengunjung: <strong>{{ number_format($totalPengunjung, 0, ',', '.') }} jiwa</strong><br>
    Total retribusi: <strong>{{ \App\Support\Rupiah::format($totalRetribusi) }}</strong>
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
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                <td class="angka">{{ number_format($item->jumlah_pengunjung, 0, ',', '.') }}</td>
                <td>{{ $item->asal_daerah }}</td>
                <td class="angka">{{ \App\Support\Rupiah::format($item->total_retribusi) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada data kunjungan pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($data->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="2">Total ({{ $data->count() }} transaksi)</td>
                <td class="angka">{{ number_format($totalPengunjung, 0, ',', '.') }}</td>
                <td></td>
                <td class="angka">{{ \App\Support\Rupiah::format($totalRetribusi) }}</td>
            </tr>
        </tfoot>
    @endif
</table>

<p style="margin-top:16px;color:#555">Dicetak pada {{ now()->translatedFormat('j F Y H:i') }} WITA</p>

@if (! empty($otomatisCetak))
    <script>window.onload = function () { window.print(); };</script>
@endif
</body>
</html>
