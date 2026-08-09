<?php

namespace App\Http\Requests\Jadwal;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalRequest extends FormRequest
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
            'NamaKelas' => ['sometimes', 'nullable', 'string', 'max:50'],
            'HariID' => ['sometimes', 'required', 'integer', 'between:1,7'],
            'JamMulai' => ['sometimes', 'required', 'date_format:H:i'],
            'JamSelesai' => ['sometimes', 'required', 'date_format:H:i', 'after:JamMulai'],
            'DosenID' => ['sometimes', 'nullable', 'string', 'exists:dosen,Login'],
            'Kapasitas' => ['sometimes', 'required', 'integer', 'min:0'],
            'RuangID' => ['sometimes', 'nullable', 'string', 'max:255'],
            'Tugas1' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'Presensi' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'UTS' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'UAS' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
