@extends('layouts.app')

@section('judul', 'Laporan')
@section('subjudul', 'Rekap harian, bulanan, tahunan')

@section('konten')
<section class="card">
    <form method="GET" action="{{ route('laporan.index') }}" class="filter">
        <div class="field">
            <label for="periode">Periode</label>
            <select id="periode" name="periode">
                <option value="harian" @selected($periode === 'harian')>Harian</option>
                <option value="bulanan" @selected($periode === 'bulanan')>Bulanan</option>
                <option value="tahunan" @selected($periode === 'tahunan')>Tahunan</option>
            </select>
        </div>
        <div class="field" data-periode="harian" @if ($periode !== 'harian') hidden @endif>
            <label for="tanggal">Waktu</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div class="field" data-periode="bulanan" @if ($periode !== 'bulanan') hidden @endif>
            <label for="bulan">Waktu</label>
            <input type="month" id="bulan" name="bulan" value="{{ $bulan }}">
        </div>
        <div class="field" data-periode="tahunan" @if ($periode !== 'tahunan') hidden @endif>
            <label for="tahun">Waktu</label>
            <input type="number" id="tahun" name="tahun" min="2000" max="2100" value="{{ $tahun }}">
        </div>
        <button type="submit" class="btn">Tampilkan</button>
        @if ($data->isNotEmpty())
            <a href="{{ route('laporan.cetak', ['periode' => $periode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-biru" style="margin-left:auto">Cetak PDF</a>
        @endif
    </form>
    @if ($errors->any())
        <p class="error-text" style="margin-top:10px">{{ $errors->first() }}</p>
    @endif
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Laporan kunjungan {{ $judul }}</h2>
            <p>Rekapitulasi data pencatatan tiket masuk gerbang utama Pantai Pannori</p>
        </div>
    </div>

    @if ($data->isEmpty())
        <p class="kosong">Tidak ada data kunjungan pada periode ini. Pilih periode lain atau catat kunjungan terlebih dahulu.</p>
    @else
        <div class="ringkas">
            <div><small>Total pengunjung</small><strong>{{ number_format($totalPengunjung, 0, ',', '.') }} jiwa</strong></div>
            <div><small>Total retribusi</small><strong>{{ \App\Support\Rupiah::format($totalRetribusi) }}</strong></div>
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
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td class="angka">{{ number_format($item->jumlah_pengunjung, 0, ',', '.') }}</td>
                            <td>{{ $item->asal_daerah }}</td>
                            <td class="angka">{{ \App\Support\Rupiah::format($item->total_retribusi) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total ({{ $data->count() }} transaksi tercatat)</td>
                        <td class="angka">{{ number_format($totalPengunjung, 0, ',', '.') }}</td>
                        <td></td>
                        <td class="angka">{{ \App\Support\Rupiah::format($totalRetribusi) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</section>
@endsection
