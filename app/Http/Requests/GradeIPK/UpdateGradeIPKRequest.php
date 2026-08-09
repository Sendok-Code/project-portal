<?php

namespace App\Http\Requests\GradeIPK;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGradeIPKRequest extends FormRequest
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
            'IPKMin' => ['required', 'numeric', 'min:0', 'max:4'],
            'IPKMax' => ['required', 'numeric', 'min:0', 'max:4'],
            'SKSMin' => ['nullable', 'integer', 'min:0'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
