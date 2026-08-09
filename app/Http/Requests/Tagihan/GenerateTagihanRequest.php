<?php

namespace App\Http\Requests\Tagihan;

use Illuminate\Foundation\Http\FormRequest;

class GenerateTagihanRequest extends FormRequest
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
            'TahunID' => ['required', 'string'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'BIPOTID' => ['required', 'integer', 'exists:bipot,BIPOTID'],
        ];
    }
}
