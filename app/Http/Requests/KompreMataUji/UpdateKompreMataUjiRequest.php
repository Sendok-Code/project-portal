<?php

namespace App\Http\Requests\KompreMataUji;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKompreMataUjiRequest extends FormRequest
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
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'KodeKompre' => ['nullable', 'string', 'max:20'],
            'Nama' => ['required', 'string', 'max:100'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
