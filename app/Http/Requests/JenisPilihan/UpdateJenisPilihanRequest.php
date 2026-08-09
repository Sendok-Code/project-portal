<?php

namespace App\Http\Requests\JenisPilihan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenisPilihanRequest extends FormRequest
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
            'Singkatan' => ['nullable', 'string', 'max:10'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'Urutan' => ['nullable', 'integer'],
            'TA' => ['required', 'in:Y,N'],
        ];
    }
}
