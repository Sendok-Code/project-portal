<?php

namespace App\Http\Requests\JenisMK;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenisMKRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:75'],
            'Nama_en' => ['nullable', 'string', 'max:200'],
            'Singkatan' => ['nullable', 'string', 'max:10'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'Urutan' => ['nullable', 'integer'],
        ];
    }
}
