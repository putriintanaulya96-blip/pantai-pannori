@extends('layouts.app')

@section('judul', 'Fasilitas')
@section('subjudul', 'Sarana dan kondisinya')

@section('konten')
<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('fasilitas.index') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari fasilitas..." aria-label="Cari fasilitas">
            <select name="kondisi" aria-label="Saring kondisi">
                <option value="">Semua kondisi</option>
                @foreach (\App\Models\Fasilitas::KONDISI as $kondisi)
                    <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{ ucfirst($kondisi) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-terang">Cari</button>
            @if (request('q') || request('kondisi'))
                <a href="{{ route('fasilitas.index') }}" class="btn btn-terang">Atur ulang</a>
            @endif
        </form>
        <a href="{{ route('fasilitas.create') }}" class="btn">+ Tambah fasilitas</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Fasilitas</th>
                    <th>Kondisi</th>
                    <th class="angka">Jumlah</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fasilitas as $item)
                    <tr>
                        <td>{{ $fasilitas->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $item->nama_fasilitas }}</strong></td>
                        <td><span class="badge badge-{{ str_replace(' ', '-', $item->kondisi) }}">{{ $item->kondisi }}</span></td>
                        <td class="angka">{{ $item->jumlah }}</td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('fasilitas.edit', $item) }}" class="link-aksi">Ubah</a>
                                <form method="POST" action="{{ route('fasilitas.destroy', $item) }}" data-konfirmasi="Hapus fasilitas &quot;{{ $item->nama_fasilitas }}&quot;?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-aksi bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="kosong">Tidak ada fasilitas yang cocok. Ubah kata kunci atau tambah fasilitas baru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $fasilitas->links('partials.pagination') }}
</section>
@endsection
