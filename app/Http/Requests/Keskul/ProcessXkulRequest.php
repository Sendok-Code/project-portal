<?php

namespace App\Http\Requests\Keskul;

use Illuminate\Foundation\Http\FormRequest;

class ProcessXkulRequest extends FormRequest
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
            'kes_status' => ['required', 'in:1,2'],
            'kes_alasan' => ['required_if:kes_status,2', 'nullable', 'string'],
            'SKPI' => ['required', 'in:0,1'],
            'kes_kegiatan' => ['required', 'string'],
            'kes_lokasi' => ['required', 'string', 'max:100'],
            'kes_pelaksana' => ['required', 'string', 'max:100'],
        ];
    }
}
