@extends('layouts.app')

@section('judul', $kunjungan ? 'Ubah kunjungan' : 'Pengunjung')
@section('subjudul', $kunjungan ? 'Perbarui data kunjungan dan tiket' : 'Catat kunjungan dan tiket masuk wisatawan secara langsung')

@section('konten')
@php
    $baris = old('tiket', $kunjungan
        ? $kunjungan->retribusi->map(fn ($r) => ['jenis_tiket_id' => $r->jenis_tiket_id, 'jumlah_tiket' => $r->jumlah_tiket])->values()->all()
        : [['jenis_tiket_id' => '', 'jumlah_tiket' => 1]]);
    $berikutnya = count($baris) ? max(array_keys($baris)) + 1 : 0;
    $galatTiket = collect(array_merge($errors->get('tiket'), $errors->get('tiket.*')))->flatten()->unique();
@endphp

<div class="dua-kolom">
    <section class="card">
        <div class="card-head">
            <div>
                <h2>{{ $kunjungan ? 'Ubah data pengunjung' : 'Pencatatan data pengunjung' }}</h2>
                <p>Isian bertanda * wajib diisi.</p>
            </div>
        </div>

        <form method="POST" action="{{ $kunjungan ? route('kunjungan.update', $kunjungan) : route('kunjungan.store') }}" novalidate>
            @csrf
            @if ($kunjungan) @method('PUT') @endif

            <div class="grid-form" style="grid-template-columns:1fr">
                <div class="field @error('tanggal_kunjungan') salah @enderror">
                    <label for="tanggal_kunjungan">Tanggal kunjungan <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan?->tanggal_kunjungan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                    @error('tanggal_kunjungan') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="field @error('jumlah_pengunjung') salah @enderror">
                    <label for="jumlah_pengunjung">Jumlah pengunjung <span class="wajib">*</span></label>
                    <input type="number" id="jumlah_pengunjung" name="jumlah_pengunjung" min="1" value="{{ old('jumlah_pengunjung', $kunjungan?->jumlah_pengunjung) }}" placeholder="0" required>
                    @error('jumlah_pengunjung') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="field @error('asal_daerah') salah @enderror">
                    <label for="asal_daerah">Asal daerah <span class="wajib">*</span></label>
                    <input type="text" id="asal_daerah" name="asal_daerah" value="{{ old('asal_daerah', $kunjungan?->asal_daerah) }}" placeholder="Contoh: Kabupaten Luwu" required>
                    @error('asal_daerah') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field @if ($galatTiket->isNotEmpty()) salah @endif">
                    <label>Tiket dibeli <span class="wajib">*</span></label>

                    @if ($jenisTiket->isEmpty())
                        <p class="error-text">Belum ada jenis tiket. Minta Admin menambahkan jenis tiket terlebih dahulu.</p>
                    @endif

                    <div id="tiket-rows" data-next="{{ $berikutnya }}">
                        @foreach ($baris as $i => $row)
                            @include('kunjungan._baris', ['i' => $i, 'row' => $row, 'jenisTiket' => $jenisTiket])
                        @endforeach
                    </div>

                    <template id="tiket-template">
                        @include('kunjungan._baris', ['i' => '__INDEX__', 'row' => ['jenis_tiket_id' => '', 'jumlah_tiket' => 1], 'jenisTiket' => $jenisTiket])
                    </template>

                    <div>
                        <button type="button" id="tambah-tiket" class="link-aksi">+ Tambah jenis tiket</button>
                    </div>

                    @foreach ($galatTiket as $pesan)
                        <p class="error-text">{{ $pesan }}</p>
                    @endforeach
                </div>
            </div>

            <div class="total-box">
                <div>
                    <small>Kalkulasi otomatis</small>
                    <span>Total retribusi</span>
                </div>
                <strong id="total-retribusi">Rp 0</strong>
            </div>

            <div class="form-aksi">
                <a href="{{ route('kunjungan.index') }}" class="btn btn-terang">Batal</a>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Riwayat kunjungan</h2>
                <p>Catatan terbaru</p>
            </div>
            <a href="{{ route('kunjungan.index') }}" class="link-aksi">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="angka">Orang</th>
                        <th>Asal daerah</th>
                        <th class="angka">Retribusi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $item)
                        <tr>
                            <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td class="angka">{{ $item->jumlah_pengunjung }}</td>
                            <td>{{ $item->asal_daerah }}</td>
                            <td class="angka">{{ \App\Support\Rupiah::format($item->total_retribusi) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="kosong">Belum ada riwayat kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
