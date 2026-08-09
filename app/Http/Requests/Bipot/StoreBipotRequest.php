<?php

namespace App\Http\Requests\Bipot;

use Illuminate\Foundation\Http\FormRequest;

class StoreBipotRequest extends FormRequest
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
            'Tahun' => ['required', 'string', 'max:10', 'exists:tahun,TahunID'],
            'Def' => ['required', 'in:Y,N'],
            'ProdiID' => ['nullable', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['nullable', 'string', 'exists:program,ProgramID'],
            'Catatan' => ['nullable', 'string'],
        ];
    }
}
