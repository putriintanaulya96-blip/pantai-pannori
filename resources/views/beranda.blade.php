@extends('layouts.app')

@section('judul', 'Beranda')
@section('subjudul', 'Pintasan menu pengelolaan')

@section('konten')
@php
    $r = $ringkasan;
    $kartu = [
        ['rute' => 'wisata.index', 'judul' => 'Data wisata', 'deskripsi' => 'Profil, koordinat, dan galeri foto', 'info' => $r['galeri'].' foto di galeri', 'tombol' => 'Buka data', 'ikon' => 'pin', 'admin' => true],
        ['rute' => 'fasilitas.index', 'judul' => 'Fasilitas', 'deskripsi' => 'Sarana dan kondisinya', 'info' => $r['fasilitas'].' fasilitas, '.$r['fasilitas_perlu_perbaikan'].' perlu perbaikan', 'tombol' => 'Buka fasilitas', 'ikon' => 'gedung', 'admin' => true],
        ['rute' => 'kunjungan.index', 'judul' => 'Pengunjung', 'deskripsi' => 'Catat kunjungan dan tiket', 'info' => number_format($r['pengunjung_bulan_ini'], 0, ',', '.').' pengunjung bulan ini', 'tombol' => 'Buka pengunjung', 'ikon' => 'orang', 'admin' => false],
        ['rute' => 'jenis-tiket.index', 'judul' => 'Tiket dan retribusi', 'deskripsi' => auth()->user()->isAdmin() ? 'Jenis tiket dan tarif' : 'Lihat tarif tiket', 'info' => $r['jenis_tiket'].' jenis tiket', 'tombol' => 'Buka tiket', 'ikon' => 'tiket', 'admin' => false],
        ['rute' => 'laporan.index', 'judul' => 'Laporan', 'deskripsi' => 'Rekap harian, bulanan, tahunan', 'info' => $r['kunjungan_bulan_ini'].' catatan kunjungan bulan ini', 'tombol' => 'Buka laporan', 'ikon' => 'laporan', 'admin' => false],
        ['rute' => 'users.index', 'judul' => 'Akun pengguna', 'deskripsi' => 'Kelola akun admin dan petugas', 'info' => $r['akun'].' akun terdaftar', 'tombol' => 'Buka akun', 'ikon' => 'akun', 'admin' => true],
    ];
@endphp

<p class="sapaan">Selamat datang, {{ auth()->user()->name }}. Pilih menu pengelolaan di bawah ini.</p>

<div class="pintasan">
    @foreach ($kartu as $k)
        @if (! $k['admin'] || auth()->user()->isAdmin())
            <section class="kartu-pintasan">
                <span class="ikon-kotak">@include('partials.ikon', ['nama' => $k['ikon']])</span>
                <h3>{{ $k['judul'] }}</h3>
                <p>{{ $k['deskripsi'] }}</p>
                <p class="info">{{ $k['info'] }}</p>
                <a href="{{ route($k['rute']) }}" class="btn">{{ $k['tombol'] }}</a>
            </section>
        @endif
    @endforeach
</div>
@endsection