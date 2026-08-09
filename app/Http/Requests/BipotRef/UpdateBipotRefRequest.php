<?php

namespace App\Http\Requests\BipotRef;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBipotRefRequest extends FormRequest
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
            'BIPOTNamaID' => ['required', 'integer', 'exists:bipotnama,BIPOTNamaID'],
            'Angkatan' => ['required', 'digits:4'],
            'TahunID' => ['required', 'string', 'max:5'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['required', 'string', 'exists:program,ProgramID'],
            'Biaya' => ['required', 'integer', 'min:0'],
            'Cicilan1' => ['nullable', 'integer', 'min:0'],
            'Cicilan2' => ['nullable', 'integer', 'min:0'],
            'Cicilan3' => ['nullable', 'integer', 'min:0'],
            'RekeningID' => ['required', 'string', 'exists:rekening,RekeningID'],
            'Urutan' => ['nullable', 'integer'],
        ];
    }
}
