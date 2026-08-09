<?php

namespace App\Http\Requests\Konsentrasi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKonsentrasiRequest extends FormRequest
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
            'Nama_en' => ['nullable', 'string', 'max:50'],
            'KonsentrasiKode' => ['nullable', 'string', 'max:20'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
