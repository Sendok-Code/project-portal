<?php

namespace App\Http\Requests\Kkn;

use Illuminate\Foundation\Http\FormRequest;

class StoreKknRequest extends FormRequest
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
            'NagariID' => ['required', 'integer', 'exists:kkn_nagari,NagariID'],
            'UkuranJaket' => ['required', 'in:M,L,XL,XXL,XXXL,4XL,5XL,6XL,7XL,8XL'],
            'NoKTP' => ['nullable', 'string', 'max:30'],
            'PrefTematik' => ['nullable', 'string', 'max:5'],
        ];
    }
}
