<?php

namespace App\Http\Requests\PraktekKerjaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLulusPraktekKerjaRequest extends FormRequest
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
            'StatusLulusID' => ['required', 'string', 'exists:statuslulus,StatusLulusID'],
            'NilaiID' => ['required', 'integer', 'exists:nilai,NilaiID'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
