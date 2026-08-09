<?php

namespace App\Http\Requests\Tahun;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTahunRequest extends FormRequest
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
            'TahunID' => ['sometimes', 'required', 'string', 'max:5'],
            'ProdiID' => ['sometimes', 'required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['sometimes', 'nullable', 'string', 'exists:program,ProgramID'],
            'Nama' => ['sometimes', 'required', 'string', 'max:50'],
            'TglKuliahMulai' => ['sometimes', 'nullable', 'date'],
            'TglKuliahSelesai' => ['sometimes', 'nullable', 'date'],
            'TglKRSMulai' => ['sometimes', 'nullable', 'date'],
            'TglKRSSelesai' => ['sometimes', 'nullable', 'date'],
            'TglKRSOnlineMulai' => ['sometimes', 'nullable', 'date'],
            'TglKRSOnlineSelesai' => ['sometimes', 'nullable', 'date'],
            'TglUbahKRSMulai' => ['sometimes', 'nullable', 'date'],
            'TglUbahKRSSelesai' => ['sometimes', 'nullable', 'date'],
            'TglBayarMulai' => ['sometimes', 'nullable', 'date'],
            'TglBayarSelesai' => ['sometimes', 'nullable', 'date'],
            'TglAutodebetSelesai' => ['sometimes', 'nullable', 'date'],
            'TglAutodebetSelesai2' => ['sometimes', 'nullable', 'date'],
            'TglKembaliUangKuliah' => ['sometimes', 'nullable', 'date'],
            'TglUTSMulai' => ['sometimes', 'nullable', 'date'],
            'TglUTSSelesai' => ['sometimes', 'nullable', 'date'],
            'TglUASMulai' => ['sometimes', 'nullable', 'date'],
            'TglUASSelesai' => ['sometimes', 'nullable', 'date'],
            'TglNilai' => ['sometimes', 'nullable', 'date'],
            'TglCetakKSS1' => ['sometimes', 'nullable', 'date'],
            'TglCetakKSS2' => ['sometimes', 'nullable', 'date'],
            'TglAkhirKSS' => ['sometimes', 'nullable', 'date'],
            'TglCuti' => ['sometimes', 'nullable', 'date'],
            'TglMundur' => ['sometimes', 'nullable', 'date'],
            'HanyaAngkatan' => ['sometimes', 'nullable', 'string', 'max:5'],
            'ProsesBuka' => ['sometimes', 'nullable', 'integer'],
            'ProsesIPK' => ['sometimes', 'nullable', 'integer'],
            'ProsesTutup' => ['sometimes', 'nullable', 'integer'],
            'SP' => ['sometimes', 'nullable', 'in:Y,N'],
            'Catatan' => ['sometimes', 'nullable', 'string'],
            'NA' => ['sometimes', 'nullable', 'in:Y,N'],
        ];
    }
}
