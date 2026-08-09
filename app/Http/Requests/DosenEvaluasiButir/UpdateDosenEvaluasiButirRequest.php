<?php

namespace App\Http\Requests\DosenEvaluasiButir;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenEvaluasiButirRequest extends FormRequest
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
            'TahunID' => ['sometimes', 'required', 'string', 'max:5'],
            'KategoriID' => ['sometimes', 'required', 'integer', 'exists:dosenevaluasi_kategori,KategoriID'],
            'Pertanyaan' => ['sometimes', 'required', 'string'],
            'JenisJawaban' => ['sometimes', 'required', 'in:D,G'],
        ];
    }
}
