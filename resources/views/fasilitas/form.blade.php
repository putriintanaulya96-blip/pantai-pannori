@extends('layouts.app')

@section('judul', $fasilitas ? 'Ubah fasilitas' : 'Tambah fasilitas')
@section('subjudul', 'Isi data fasilitas dan kondisinya')

@section('konten')
<section class="card">
    <form method="POST" action="{{ $fasilitas ? route('fasilitas.update', $fasilitas) : route('fasilitas.store') }}" novalidate>
        @csrf
        @if ($fasilitas) @method('PUT') @endif

        <div class="grid-form">
            <div class="field @error('nama_fasilitas') salah @enderror">
                <label for="nama_fasilitas">Nama fasilitas <span class="wajib">*</span></label>
                <input type="text" id="nama_fasilitas" name="nama_fasilitas" value="{{ old('nama_fasilitas', $fasilitas?->nama_fasilitas) }}" required>
                @error('nama_fasilitas') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('kondisi') salah @enderror">
                <label for="kondisi">Kondisi <span class="wajib">*</span></label>
                <select id="kondisi" name="kondisi" required>
                    @foreach (\App\Models\Fasilitas::KONDISI as $kondisi)
                        <option value="{{ $kondisi }}" @selected(old('kondisi', $fasilitas?->kondisi ?? 'baik') === $kondisi)>{{ ucfirst($kondisi) }}</option>
                    @endforeach
                </select>
                @error('kondisi') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('jumlah') salah @enderror">
                <label for="jumlah">Jumlah unit <span class="wajib">*</span></label>
                <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', $fasilitas?->jumlah ?? 1) }}" required>
                @error('jumlah') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('keterangan') salah @enderror">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $fasilitas?->keterangan) }}" placeholder="Boleh dikosongkan">
                @error('keterangan') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-aksi">
            <a href="{{ route('fasilitas.index') }}" class="btn btn-terang">Batal</a>
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</section>
@endsection
