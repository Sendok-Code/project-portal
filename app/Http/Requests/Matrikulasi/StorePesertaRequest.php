<?php

namespace App\Http\Requests\Matrikulasi;

use Illuminate\Foundation\Http\FormRequest;

class StorePesertaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'MhswID' => ['required', 'exists:mhsw,MhswID'],
        ];
    }
}
