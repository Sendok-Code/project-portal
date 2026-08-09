<?php

namespace App\Http\Requests\Nilai;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNilaiRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:10'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'Bobot' => ['required', 'numeric', 'min:0', 'max:4'],
            'NilaiMin' => ['required', 'numeric', 'min:0', 'max:100'],
            'NilaiMax' => ['required', 'numeric', 'min:0', 'max:100'],
            'Lulus' => ['required', 'in:Y,N'],
            'BisaRemedial' => ['required', 'in:Y,N'],
            'HitungIPK' => ['required', 'in:Y,N'],
            'MaxSKS' => ['nullable', 'integer', 'min:0'],
            'Deskripsi' => ['nullable', 'string', 'max:255'],
        ];
    }
}
