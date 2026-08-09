<?php

namespace App\Http\Requests\Jenjang;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJenjangRequest extends FormRequest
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
            'JenjangID' => ['required', 'string', 'max:5', Rule::unique('jenjang', 'JenjangID')],
            'Nama' => ['required', 'string', 'max:100'],
            'Nama_en' => ['nullable', 'string', 'max:100'],
            'Jenjang' => ['nullable', 'string', 'max:50'],
            'Def' => ['required', 'in:Y,N'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
