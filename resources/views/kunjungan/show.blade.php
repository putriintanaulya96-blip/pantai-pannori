@extends('layouts.app')

@section('judul', 'Detail kunjungan')
@section('subjudul', 'Rincian pengunjung dan retribusi')

@section('konten')
<section class="card">
    <dl class="detail">
        <dt>Tanggal kunjungan</dt>
        <dd>{{ $kunjungan->tanggal_kunjungan->translatedFormat('j F Y') }}</dd>
        <dt>Jumlah pengunjung</dt>
        <dd>{{ number_format($kunjungan->jumlah_pengunjung, 0, ',', '.') }} orang</dd>
        <dt>Asal daerah</dt>
        <dd>{{ $kunjungan->asal_daerah }}</dd>
        <dt>Dicatat oleh</dt>
        <dd>{{ $kunjungan->user->name }}</dd>
    </dl>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Jenis tiket</th>
                    <th class="angka">Tarif</th>
                    <th class="angka">Jumlah</th>
                    <th class="angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kunjungan->retribusi as $baris)
                    <tr>
                        <td>{{ $baris->jenisTiket->nama_tiket }}</td>
                        <td class="angka">{{ \App\Support\Rupiah::format($baris->jenisTiket->tarif) }}</td>
                        <td class="angka">{{ $baris->jumlah_tiket }}</td>
                        <td class="angka">{{ \App\Support\Rupiah::format($baris->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Total retribusi</td>
                    <td class="angka">{{ \App\Support\Rupiah::format($kunjungan->total_retribusi) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="form-aksi">
        <a href="{{ route('kunjungan.index') }}" class="btn btn-terang">Kembali</a>
        <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn">Ubah data</a>
    </div>
</section>
@endsection
