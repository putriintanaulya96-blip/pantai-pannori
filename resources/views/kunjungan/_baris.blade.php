<div class="tiket-row">
    <select name="tiket[{{ $i }}][jenis_tiket_id]" aria-label="Jenis tiket" required>
        <option value="">Pilih jenis tiket</option>
        @foreach ($jenisTiket as $jt)
            <option value="{{ $jt->id }}" data-tarif="{{ (float) $jt->tarif }}" @selected((string) ($row['jenis_tiket_id'] ?? '') === (string) $jt->id)>{{ $jt->nama_tiket }} ({{ \App\Support\Rupiah::format($jt->tarif) }})</option>
        @endforeach
    </select>
    <input type="number" name="tiket[{{ $i }}][jumlah_tiket]" value="{{ $row['jumlah_tiket'] ?? 1 }}" min="1" aria-label="Jumlah tiket" required>
    <button type="button" class="hapus-tiket" aria-label="Hapus baris tiket">&times;</button>
</div>
