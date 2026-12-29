<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_kunjungan' => ['required', 'date'],
            'jumlah_pengunjung' => ['required', 'integer', 'min:1'],
            'asal_daerah' => ['required', 'string', 'max:100'],
            'tiket' => ['required', 'array', 'min:1'],
            'tiket.*.jenis_tiket_id' => ['required', 'integer', 'exists:jenis_tiket,id', 'distinct'],
            'tiket.*.jumlah_tiket' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'tiket.required' => 'Pilih minimal satu jenis tiket.',
            'tiket.min' => 'Pilih minimal satu jenis tiket.',
            'tiket.*.jenis_tiket_id.required' => 'Jenis tiket wajib dipilih pada setiap baris.',
            'tiket.*.jenis_tiket_id.distinct' => 'Jenis tiket tidak boleh dipilih dua kali.',
            'tiket.*.jenis_tiket_id.exists' => 'Jenis tiket yang dipilih tidak tersedia.',
            'tiket.*.jumlah_tiket.required' => 'Jumlah tiket wajib diisi pada setiap baris.',
            'tiket.*.jumlah_tiket.min' => 'Jumlah tiket minimal 1.',
        ];
    }
}
