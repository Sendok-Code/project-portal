<?php

namespace App\Http\Requests\MhswPindahan;

use Illuminate\Foundation\Http\FormRequest;

class StorePindahanProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ProgramID' => ['required', 'exists:program,ProgramID'],
            'TahunID' => ['required', 'string'],
            // Map of KRSID => target JadwalID, one entry per non-final KRS row being moved.
            'Mapping' => ['required', 'array', 'min:1'],
            'Mapping.*' => ['required', 'integer'],
        ];
    }
}
