<?php

namespace App\Http\Requests\AjuanCuti;

use Illuminate\Foundation\Http\FormRequest;

class StoreAjuanCutiRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:5'],
        ];
    }
}
