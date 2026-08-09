<?php

namespace App\Http\Requests\MahasiswaBaru;

use Illuminate\Foundation\Http\FormRequest;

class ProsesMahasiswaBaruRequest extends FormRequest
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
            'BIPOTID' => ['nullable', 'integer', 'exists:bipot,BIPOTID'],
        ];
    }
}
