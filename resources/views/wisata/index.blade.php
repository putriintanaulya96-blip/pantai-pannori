@extends('layouts.app')

@section('judul', 'Data wisata')
@section('subjudul', 'Profil, koordinat, dan galeri foto')

@section('konten')
<section class="card">
    <div class="card-head"><h2>Profil objek wisata</h2></div>

    <form method="POST" action="{{ route('wisata.update', $wisata) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="grid-form">
            <div class="field @error('nama_wisata') salah @enderror">
                <label for="nama_wisata">Nama wisata <span class="wajib">*</span></label>
                <input type="text" id="nama_wisata" name="nama_wisata" value="{{ old('nama_wisata', $wisata->nama_wisata) }}" required>
                @error('nama_wisata') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('jam_operasional') salah @enderror">
                <label for="jam_operasional">Jam operasional <span class="wajib">*</span></label>
                <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $wisata->jam_operasional) }}" required>
                @error('jam_operasional') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field penuh @error('alamat') salah @enderror">
                <label for="alamat">Alamat <span class="wajib">*</span></label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $wisata->alamat) }}" required>
                @error('alamat') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('latitude') salah @enderror">
                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" inputmode="decimal" value="{{ old('latitude', $wisata->latitude) }}" placeholder="contoh: -3.1234567">
                @error('latitude') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('longitude') salah @enderror">
                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" inputmode="decimal" value="{{ old('longitude', $wisata->longitude) }}" placeholder="contoh: 120.1234567">
                @error('longitude') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field penuh @error('deskripsi') salah @enderror">
                <label for="deskripsi">Deskripsi <span class="wajib">*</span></label>
                <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                @error('deskripsi') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="form-aksi" style="justify-content:flex-start">
            <button type="submit" class="btn">Simpan profil</button>
        </div>
    </form>
</section>

<section class="card">
    <div class="card-head"><h2>Galeri foto</h2></div>

    <details class="tambah-foto" @if ($errors->has('foto') || $errors->has('judul_foto')) open @endif>
        <summary class="btn">+ Tambah foto</summary>
        <div class="isi">
            <form method="POST" action="{{ route('galeri.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="grid-form">
                    <div class="field @error('judul_foto') salah @enderror">
                        <label for="judul_foto">Judul foto <span class="wajib">*</span></label>
                        <input type="text" id="judul_foto" name="judul_foto" value="{{ old('judul_foto') }}" placeholder="contoh: Garis pantai" required>
                        @error('judul_foto') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="field @error('foto') salah @enderror">
                        <label for="foto">File foto <span class="wajib">*</span></label>
                        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" required>
                        <small>Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                        @error('foto') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="form-aksi" style="justify-content:flex-start">
                    <button type="submit" class="btn btn-biru">Unggah foto</button>
                </div>
            </form>
        </div>
    </details>

    @if ($galeri->isEmpty())
        <p class="kosong">Belum ada foto. Pilih Tambah foto untuk mengunggah foto pertama.</p>
    @else
        <div class="galeri">
            @foreach ($galeri as $foto)
                <figure class="foto">
                    <div class="gambar">
                        <img src="{{ asset('storage/'.$foto->file_foto) }}" alt="{{ $foto->judul_foto }}" loading="lazy">
                    </div>
                    <figcaption>
                        <span>{{ $foto->judul_foto }}</span>
                        <form method="POST" action="{{ route('galeri.destroy', $foto) }}" data-konfirmasi="Hapus foto &quot;{{ $foto->judul_foto }}&quot;?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-aksi bahaya">Hapus</button>
                        </form>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif
</section>
@endsection
