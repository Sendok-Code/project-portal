<?php

namespace App\Http\Requests\MataKuliah;

use Illuminate\Foundation\Http\FormRequest;

class StoreMataKuliahRequest extends FormRequest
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
            'KurikulumID' => ['required', 'integer', 'exists:kurikulum,KurikulumID'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'MKKode' => ['required', 'string', 'max:20'],
            'Nama' => ['required', 'string', 'max:100'],
            'Nama_en' => ['nullable', 'string', 'max:100'],
            'Singkatan' => ['nullable', 'string', 'max:100'],
            'Wajib' => ['required', 'in:Y,N'],
            'Sesi' => ['required', 'integer', 'min:1'],
            'SKS' => ['required', 'integer', 'min:0'],
            'SKSTatapMuka' => ['nullable', 'integer', 'min:0'],
            'SKSPraktikum' => ['nullable', 'integer', 'min:0'],
            'Prasyarat' => ['nullable', 'string', 'max:255'],
            'Deskripsi' => ['nullable', 'string'],
            'Keterangan' => ['nullable', 'string'],
            'TugasAkhir' => ['required', 'in:Y,N'],
            'Komprehensif' => ['required', 'in:Y,N'],
            'PraktekKerja' => ['required', 'in:Y,N'],
            'KKN' => ['required', 'in:Y,N'],
        ];
    }
}
