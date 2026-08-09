<?php

namespace App\Http\Requests\JadwalNilai;

use Illuminate\Foundation\Http\FormRequest;

class ReopenNilaiRequest extends FormRequest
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
            'Alasan' => ['required', 'string', 'min:10', 'max:240'],
        ];
    }
}
