<?php

namespace App\Http\Requests\DosenEvaluasiButir;

use Illuminate\Foundation\Http\FormRequest;

class StoreDosenEvaluasiButirRequest extends FormRequest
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
            'KategoriID' => ['required', 'integer', 'exists:dosenevaluasi_kategori,KategoriID'],
            'Pertanyaan' => ['required', 'string'],
            'JenisJawaban' => ['required', 'in:D,G'],
        ];
    }
}
