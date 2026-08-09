<?php

namespace App\Http\Requests\GradeIPK;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeIPKRequest extends FormRequest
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
            'GradeIPK' => ['required', 'string', 'max:5', Rule::unique('gradeipk', 'GradeIPK')],
            'IPKMin' => ['required', 'numeric', 'min:0', 'max:4'],
            'IPKMax' => ['required', 'numeric', 'min:0', 'max:4'],
            'SKSMin' => ['nullable', 'integer', 'min:0'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
