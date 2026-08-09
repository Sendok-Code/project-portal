<?php

namespace App\Http\Requests\Tahun;

use Illuminate\Foundation\Http\FormRequest;

class StoreTahunRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:5'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['nullable', 'string', 'exists:program,ProgramID'],
            'Nama' => ['required', 'string', 'max:50'],
            'TglKuliahMulai' => ['nullable', 'date'],
            'TglKuliahSelesai' => ['nullable', 'date'],
            'TglKRSMulai' => ['nullable', 'date'],
            'TglKRSSelesai' => ['nullable', 'date'],
            'TglKRSOnlineMulai' => ['nullable', 'date'],
            'TglKRSOnlineSelesai' => ['nullable', 'date'],
            'TglUbahKRSMulai' => ['nullable', 'date'],
            'TglUbahKRSSelesai' => ['nullable', 'date'],
            'TglBayarMulai' => ['nullable', 'date'],
            'TglBayarSelesai' => ['nullable', 'date'],
            'TglAutodebetSelesai' => ['nullable', 'date'],
            'TglAutodebetSelesai2' => ['nullable', 'date'],
            'TglKembaliUangKuliah' => ['nullable', 'date'],
            'TglUTSMulai' => ['nullable', 'date'],
            'TglUTSSelesai' => ['nullable', 'date'],
            'TglUASMulai' => ['nullable', 'date'],
            'TglUASSelesai' => ['nullable', 'date'],
            'TglNilai' => ['nullable', 'date'],
            'TglCetakKSS1' => ['nullable', 'date'],
            'TglCetakKSS2' => ['nullable', 'date'],
            'TglAkhirKSS' => ['nullable', 'date'],
            'TglCuti' => ['nullable', 'date'],
            'TglMundur' => ['nullable', 'date'],
            'HanyaAngkatan' => ['nullable', 'string', 'max:5'],
            'ProsesBuka' => ['nullable', 'integer'],
            'ProsesIPK' => ['nullable', 'integer'],
            'ProsesTutup' => ['nullable', 'integer'],
            'SP' => ['nullable', 'in:Y,N'],
            'Catatan' => ['nullable', 'string'],
            'NA' => ['nullable', 'in:Y,N'],
        ];
    }
}
