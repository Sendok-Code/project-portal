<?php

namespace App\Http\Requests\Matrikulasi;

use Illuminate\Foundation\Http\FormRequest;

class SaveMatrikulasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nama' => ['required', 'string', 'max:100'],
            'TahunID' => ['required', 'string', 'max:10'],
            'KapasitasMaksimum' => ['required', 'integer', 'min:1'],
        ];
    }
}
