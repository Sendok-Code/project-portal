<?php

namespace App\Http\Requests\Pejabat;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePejabatRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:255'],
            'Jabatan' => ['required', 'string', 'max:75'],
            'KodeJabatan' => ['required', 'string', 'max:50'],
            'NIP' => ['nullable', 'string', 'max:50'],
            'Urutan' => ['nullable', 'integer'],
            'FakultasID' => ['nullable', 'string', 'exists:fakultas,FakultasID'],
            'ProdiID' => ['nullable', 'string', 'exists:prodi,ProdiID'],
        ];
    }
}
