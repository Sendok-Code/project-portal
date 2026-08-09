<?php

namespace App\Http\Requests\JenisLibur;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenisLiburRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'Nama' => ['required', 'string', 'max:50'],
            'Warna' => ['required', 'string', 'max:7'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
