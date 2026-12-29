@extends('layouts.app')

@section('judul', $akun ? 'Ubah akun' : 'Tambah akun')
@section('subjudul', 'Akun dibuat oleh Admin; tidak ada pendaftaran mandiri')

@section('konten')
<section class="card">
    <form method="POST" action="{{ $akun ? route('users.update', $akun) : route('users.store') }}" novalidate>
        @csrf
        @if ($akun) @method('PUT') @endif

        <div class="grid-form">
            <div class="field @error('name') salah @enderror">
                <label for="name">Nama <span class="wajib">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $akun?->name) }}" required>
                @error('name') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('email') salah @enderror">
                <label for="email">Email <span class="wajib">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $akun?->email) }}" required>
                @error('email') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field @error('role') salah @enderror">
                <label for="role">Peran <span class="wajib">*</span></label>
                <select id="role" name="role" required>
                    <option value="petugas" @selected(old('role', $akun?->role ?? 'petugas') === 'petugas')>Petugas</option>
                    <option value="admin" @selected(old('role', $akun?->role) === 'admin')>Admin</option>
                </select>
                @error('role') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field"></div>
            <div class="field @error('password') salah @enderror">
                <label for="password">Kata sandi @unless ($akun) <span class="wajib">*</span> @endunless</label>
                <input type="password" id="password" name="password" autocomplete="new-password" @unless ($akun) required @endunless>
                <small>{{ $akun ? 'Kosongkan jika kata sandi tidak diganti. ' : '' }}Minimal 8 karakter.</small>
                @error('password') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>

        <div class="form-aksi">
            <a href="{{ route('users.index') }}" class="btn btn-terang">Batal</a>
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</section>
@endsection
