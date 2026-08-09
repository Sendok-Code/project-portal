<?php

namespace App\Http\Requests\JenisPresensi;

use Illuminate\Foundation\Http\FormRequest;

class SaveJenisPresensiRequest extends FormRequest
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
        $rules = [
            'Nama' => ['required', 'string', 'max:50'],
            'Nilai' => ['required', 'integer', 'min:0'],
            'Def' => ['required', 'in:Y,N'],
        ];

        if ($this->isMethod('post')) {
            $rules['JenisPresensiID'] = ['required', 'string', 'max:5', 'unique:jenispresensi,JenisPresensiID'];
        }

        return $rules;
    }
}
