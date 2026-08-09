<?php

namespace App\Http\Requests\Kampus;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKampusRequest extends FormRequest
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
            'KampusID' => ['required', 'string', 'max:20', Rule::unique('kampus', 'KampusID')],
            'Nama' => ['required', 'string', 'max:50'],
            'Kode' => ['required', 'string', 'max:4'],
            'Alamat' => ['nullable', 'string', 'max:255'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Fax' => ['nullable', 'string', 'max:50'],
        ];
    }
}
