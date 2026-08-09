<?php

namespace App\Http\Requests\Jenjang;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenjangRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:100'],
            'Nama_en' => ['nullable', 'string', 'max:100'],
            'Jenjang' => ['nullable', 'string', 'max:50'],
            'Def' => ['required', 'in:Y,N'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
