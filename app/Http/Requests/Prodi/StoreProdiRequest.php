<?php

namespace App\Http\Requests\Prodi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProdiRequest extends FormRequest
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
            'ProdiID' => ['required', 'string', 'max:20', Rule::unique('prodi', 'ProdiID')],
            'FakultasID' => ['required', 'string', 'exists:fakultas,FakultasID'],
            'JenjangID' => ['nullable', 'string', 'exists:jenjang,JenjangID'],
            'Nama' => ['required', 'string', 'max:120'],
            'Nama_en' => ['nullable', 'string', 'max:200'],
            'Gelar' => ['nullable', 'string', 'max:50'],
            'GelarLengkap' => ['nullable', 'string', 'max:200'],
            'Jurusan' => ['nullable', 'string', 'max:100'],
            'Akreditasi' => ['nullable', 'string', 'max:25'],
            'Urutan' => ['nullable', 'integer'],
            'Telepon' => ['nullable', 'string', 'max:20'],
            'Email' => ['nullable', 'email', 'max:255'],
            'Pejabat' => ['nullable', 'string', 'max:50'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'Wakil' => ['nullable', 'string', 'max:100'],
            'NIDN' => ['nullable', 'string', 'max:20'],
            'NIP' => ['nullable', 'string', 'max:30'],
            'TotalSKS' => ['nullable', 'integer', 'min:0'],
            'BatasStudi' => ['nullable', 'integer', 'min:0'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
