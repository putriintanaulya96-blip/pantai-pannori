@extends('layouts.app')

@section('judul', 'Akun pengguna')
@section('subjudul', 'Kelola akun admin dan petugas')

@section('konten')
<section class="card">
    <div class="toolbar" style="justify-content:flex-end">
        <a href="{{ route('users.create') }}" class="btn">+ Tambah akun</a>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $akun)
                    <tr>
                        <td><strong>{{ $akun->name }}</strong></td>
                        <td>{{ $akun->email }}</td>
                        <td><span class="badge badge-{{ $akun->role }}">{{ ucfirst($akun->role) }}</span></td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('users.edit', $akun) }}" class="link-aksi">Ubah</a>
                                @if ($akun->id === auth()->id())
                                    <span style="color:var(--muted)">Akun yang dipakai</span>
                                @else
                                    <form method="POST" action="{{ route('users.destroy', $akun) }}" data-konfirmasi="Hapus akun &quot;{{ $akun->name }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-aksi bahaya">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
