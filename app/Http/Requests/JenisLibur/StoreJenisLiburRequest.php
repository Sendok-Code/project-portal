<?php

namespace App\Http\Requests\JenisLibur;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJenisLiburRequest extends FormRequest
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
            'JenisLiburID' => ['required', 'string', 'max:10', Rule::unique('jenislibur', 'JenisLiburID')],
            'Nama' => ['required', 'string', 'max:50'],
            'Warna' => ['required', 'string', 'max:7'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
