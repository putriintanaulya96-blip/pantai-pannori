@extends('layouts.app')

@section('judul', 'Pengunjung')
@section('subjudul', 'Riwayat kunjungan dan retribusi')

@section('konten')
<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('kunjungan.index') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari asal daerah..." aria-label="Cari asal daerah">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Saring tanggal" style="max-width:190px">
            <button type="submit" class="btn btn-terang">Cari</button>
            @if (request('q') || request('tanggal'))
                <a href="{{ route('kunjungan.index') }}" class="btn btn-terang">Atur ulang</a>
            @endif
        </form>
        <a href="{{ route('kunjungan.create') }}" class="btn">+ Catat pengunjung</a>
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
                    <th>Pencatat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kunjungan as $item)
                    <tr>
                        <td>{{ $kunjungan->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td class="angka">{{ number_format($item->jumlah_pengunjung, 0, ',', '.') }}</td>
                        <td>{{ $item->asal_daerah }}</td>
                        <td class="angka">{{ \App\Support\Rupiah::format($item->total_retribusi) }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('kunjungan.show', $item) }}" class="link-aksi">Lihat</a>
                                <a href="{{ route('kunjungan.edit', $item) }}" class="link-aksi">Ubah</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('kunjungan.destroy', $item) }}" data-konfirmasi="Hapus data kunjungan tanggal {{ $item->tanggal_kunjungan->format('d/m/Y') }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-aksi bahaya">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="kosong">Belum ada data kunjungan yang cocok. Pilih Catat pengunjung untuk menambah data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $kunjungan->links('partials.pagination') }}
</section>
@endsection
