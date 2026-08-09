<?php

namespace App\Http\Requests\MatriMataUji;

use Illuminate\Foundation\Http\FormRequest;

class SaveMatriMataUjiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'Nama' => ['required', 'string', 'max:100'],
            'Keterangan' => ['nullable', 'string', 'max:255'],
        ];

        if ($this->isMethod('post')) {
            $rules['MatriMataUjiID'] = ['required', 'string', 'max:10', 'unique:matrimatauji,MatriMataUjiID'];
        }

        return $rules;
    }
}
