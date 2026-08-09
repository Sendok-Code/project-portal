<?php

namespace App\Http\Requests\Kelas;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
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
            'Nama' => ['sometimes', 'required', 'string', 'max:50'],
            'ProdiID' => ['sometimes', 'required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['sometimes', 'nullable', 'string', 'exists:program,ProgramID'],
            'TahunID' => ['sometimes', 'nullable', 'string', 'max:10'],
            'KapasitasMaksimum' => ['sometimes', 'required', 'integer', 'min:0'],
            'NA' => ['sometimes', 'nullable', 'in:Y,N'],
        ];
    }
}
