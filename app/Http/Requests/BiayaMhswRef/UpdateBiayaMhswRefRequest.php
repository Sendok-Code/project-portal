<?php

namespace App\Http\Requests\BiayaMhswRef;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBiayaMhswRefRequest extends FormRequest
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
            'JenjangID' => ['required', 'string', 'exists:jenjang,JenjangID'],
            'ProgramID' => ['required', 'string', 'exists:program,ProgramID'],
            'TahunID' => ['required', 'string', 'max:10'],
            'Sesi' => ['required', 'integer', 'min:1'],
            'Biaya' => ['required', 'integer', 'min:0'],
        ];
    }
}
