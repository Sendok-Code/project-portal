<?php

namespace App\Http\Requests\Remedial;

use Illuminate\Foundation\Http\FormRequest;

class StoreKrsRemedialRequest extends FormRequest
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
            'KRSID' => ['required', 'integer', 'exists:krs,KRSID'],
        ];
    }
}
