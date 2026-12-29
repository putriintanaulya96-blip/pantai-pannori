<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisTiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_tiket' => ['required', 'string', 'max:100'],
            'tarif' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }
}
