<?php

namespace App\Http\Requests\MhswPindahan;

use Illuminate\Foundation\Http\FormRequest;

class StorePindahanProdiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ProdiID' => ['required', 'exists:prodi,ProdiID'],
            'ProgramID' => ['required', 'exists:program,ProgramID'],
            'TahunID' => ['required', 'string'],
            'MahasiswaBaru' => ['nullable', 'boolean'],
            'CatatanKeluar' => ['nullable', 'string', 'max:255'],
        ];
    }
}
