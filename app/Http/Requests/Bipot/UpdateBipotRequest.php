<?php

namespace App\Http\Requests\Bipot;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBipotRequest extends FormRequest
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
            'Def' => ['sometimes', 'required', 'in:Y,N'],
            'ProdiID' => ['sometimes', 'nullable', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['sometimes', 'nullable', 'string', 'exists:program,ProgramID'],
            'Catatan' => ['sometimes', 'nullable', 'string'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
