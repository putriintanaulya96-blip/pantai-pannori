@extends('layouts.app')

@section('judul', $tiket ? 'Ubah jenis tiket' : 'Tambah jenis tiket')
@section('subjudul', 'Nama tiket dan tarif per tiket')

@section('konten')
<section class="card">
    <form method="POST" action="{{ $tiket ? route('jenis-tiket.update', $tiket) : route('jenis-tiket.store') }}" novalidate>
        @csrf
        @if ($tiket) @method('PUT') @endif

        <div class="grid-form">
            <div class="field @error('nama_tiket') salah @enderror">
                <label for="nama_tiket">Nama tiket <span class="wajib">*</span></label>
                <input type="text" id="nama_tiket" name="nama_tiket" value="{{ old('nama_tiket', $tiket?->nama_tiket) }}" placeholder="contoh: Tiket masuk" required>
                @error('nama_tiket') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('tarif') salah @enderror">
                <label for="tarif">Tarif per tiket (Rp) <span class="wajib">*</span></label>
                <input type="number" id="tarif" name="tarif" min="0" step="1" value="{{ old('tarif', $tiket ? (int) $tiket->tarif : '') }}" required>
                @error('tarif') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-aksi">
            <a href="{{ route('jenis-tiket.index') }}" class="btn btn-terang">Batal</a>
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</section>
@endsection
