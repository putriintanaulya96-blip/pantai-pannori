<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ObjekWisataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pembatasan peran dilakukan oleh middleware pada route
    }

    public function rules(): array
    {
        return [
            'nama_wisata' => ['required', 'string', 'max:100'],
            'jam_operasional' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
