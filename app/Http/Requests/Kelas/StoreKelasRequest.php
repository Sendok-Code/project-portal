<?php

namespace App\Http\Requests\Kelas;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:50'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['nullable', 'string', 'exists:program,ProgramID'],
            'TahunID' => ['nullable', 'string', 'max:10'],
            'KapasitasMaksimum' => ['required', 'integer', 'min:0'],
            'NA' => ['nullable', 'in:Y,N'],
        ];
    }
}
