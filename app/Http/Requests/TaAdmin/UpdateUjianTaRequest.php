<?php

namespace App\Http\Requests\TaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUjianTaRequest extends FormRequest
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
            'Penguji' => ['required', 'string', 'exists:dosen,Login'],
            'Tanggal' => ['required', 'date'],
            'Jam' => ['required'],
        ];
    }
}
