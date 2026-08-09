<?php

namespace App\Http\Requests\KompreAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKomponenKompreRequest extends FormRequest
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
            'Tanggal' => ['nullable', 'date'],
            'JamMulai' => ['nullable'],
            'JamSelesai' => ['nullable'],
            'RuangID' => ['nullable', 'string', 'exists:ruang,RuangID'],
            'Nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
