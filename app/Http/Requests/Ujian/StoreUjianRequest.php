<?php

namespace App\Http\Requests\Ujian;

use Illuminate\Foundation\Http\FormRequest;

class StoreUjianRequest extends FormRequest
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
            'Tanggal' => ['required', 'date'],
            'JamMulai' => ['required'],
            'JamSelesai' => ['required'],
            'RuangID' => ['nullable', 'string', 'max:20'],
        ];
    }
}
