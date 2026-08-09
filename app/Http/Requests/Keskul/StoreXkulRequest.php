<?php

namespace App\Http\Requests\Keskul;

use Illuminate\Foundation\Http\FormRequest;

class StoreXkulRequest extends FormRequest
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
            'kes_unsur' => ['required', 'integer', 'exists:xkul_unsur,UnsurID'],
            'kes_subunsur' => ['required', 'integer', 'exists:xkul_subunsur,SubUnsurID'],
            'kes_subsubunsur' => ['required', 'integer', 'exists:xkul_subsubunsur,SubSubUnsurID'],
            'kes_butir' => ['required', 'integer', 'exists:xkul_butir,ButirID'],
            'kes_kegiatan' => ['required', 'string'],
            'kes_lokasi' => ['required', 'string', 'max:100'],
            'kes_pelaksana' => ['required', 'string', 'max:100'],
            'kes_kegiatan_english' => ['nullable', 'string'],
            'kes_lokasi_english' => ['nullable', 'string', 'max:100'],
            'kes_pelaksana_english' => ['nullable', 'string', 'max:100'],
            'kes_mulai' => ['required', 'date'],
            'kes_selesai' => ['required', 'date', 'after_or_equal:kes_mulai'],
        ];
    }
}
