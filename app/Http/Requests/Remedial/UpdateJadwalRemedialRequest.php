<?php

namespace App\Http\Requests\Remedial;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalRemedialRequest extends FormRequest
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
            'DosenID' => ['nullable', 'string', 'exists:dosen,Login'],
            'TglMulai' => ['nullable', 'date'],
            'TglSelesai' => ['nullable', 'date'],
            'TglUjian' => ['nullable', 'date'],
            'JamMulaiUjian' => ['nullable'],
            'JamSelesaiUjian' => ['nullable'],
            'UjianRuangID' => ['nullable', 'string', 'exists:ruang,RuangID'],
            'Kapasitas' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
