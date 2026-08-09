<?php

namespace App\Http\Requests\MataKuliah;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMataKuliahRequest extends FormRequest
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
            'KurikulumID' => ['sometimes', 'required', 'integer', 'exists:kurikulum,KurikulumID'],
            'ProdiID' => ['sometimes', 'required', 'string', 'exists:prodi,ProdiID'],
            'MKKode' => ['sometimes', 'required', 'string', 'max:20'],
            'Nama' => ['sometimes', 'required', 'string', 'max:100'],
            'Nama_en' => ['sometimes', 'nullable', 'string', 'max:100'],
            'Singkatan' => ['sometimes', 'nullable', 'string', 'max:100'],
            'Wajib' => ['sometimes', 'required', 'in:Y,N'],
            'Sesi' => ['sometimes', 'required', 'integer', 'min:1'],
            'SKS' => ['sometimes', 'required', 'integer', 'min:0'],
            'SKSTatapMuka' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'SKSPraktikum' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'Prasyarat' => ['sometimes', 'nullable', 'string', 'max:255'],
            'Deskripsi' => ['sometimes', 'nullable', 'string'],
            'Keterangan' => ['sometimes', 'nullable', 'string'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
            'TugasAkhir' => ['sometimes', 'required', 'in:Y,N'],
            'Komprehensif' => ['sometimes', 'required', 'in:Y,N'],
            'PraktekKerja' => ['sometimes', 'required', 'in:Y,N'],
            'KKN' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
