<?php

namespace App\Http\Requests\KompreAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLulusKompreRequest extends FormRequest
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
            'Lulus' => ['required', 'in:Y,N'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
