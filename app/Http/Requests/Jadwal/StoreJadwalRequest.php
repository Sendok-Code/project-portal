<?php

namespace App\Http\Requests\Jadwal;

use Illuminate\Foundation\Http\FormRequest;

class StoreJadwalRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:10', 'exists:tahun,TahunID'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['nullable', 'string', 'exists:program,ProgramID'],
            'MKID' => ['required', 'integer', 'exists:mk,MKID'],
            'NamaKelas' => ['nullable', 'string', 'max:50'],
            'HariID' => ['required', 'integer', 'between:1,7'],
            'JamMulai' => ['required', 'date_format:H:i'],
            'JamSelesai' => ['required', 'date_format:H:i', 'after:JamMulai'],
            'SKS' => ['required', 'integer', 'min:0'],
            'DosenID' => ['nullable', 'string', 'exists:dosen,Login'],
            'Kapasitas' => ['required', 'integer', 'min:0'],
            'RuangID' => ['nullable', 'string', 'max:255'],
            'Tugas1' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'Presensi' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'UTS' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'UAS' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
