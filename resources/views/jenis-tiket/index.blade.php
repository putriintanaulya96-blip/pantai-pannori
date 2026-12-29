@extends('layouts.app')

@section('judul', 'Tiket dan retribusi')
@section('subjudul', auth()->user()->isAdmin() ? 'Jenis tiket dan tarif' : 'Daftar tarif tiket (hanya lihat)')

@section('konten')
<section class="card">
    @if (auth()->user()->isAdmin())
        <div class="toolbar" style="justify-content:flex-end">
            <a href="{{ route('jenis-tiket.create') }}" class="btn">+ Tambah jenis tiket</a>
        </div>
    @endif

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama tiket</th>
                    <th class="angka">Tarif per tiket</th>
                    @if (auth()->user()->isAdmin()) <th>Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($tiket as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->nama_tiket }}</strong></td>
                        <td class="angka">{{ \App\Support\Rupiah::format($item->tarif) }}</td>
                        @if (auth()->user()->isAdmin())
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('jenis-tiket.edit', $item) }}" class="link-aksi">Ubah</a>
                                    <form method="POST" action="{{ route('jenis-tiket.destroy', $item) }}" data-konfirmasi="Hapus jenis tiket &quot;{{ $item->nama_tiket }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-aksi bahaya">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Belum ada jenis tiket. Tambahkan jenis tiket agar kunjungan dapat dicatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
