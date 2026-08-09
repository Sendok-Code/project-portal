<?php

namespace App\Http\Requests\HariLibur;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHariLiburRequest extends FormRequest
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
            'TanggalMulai' => ['nullable', 'date'],
            'TanggalSelesai' => ['nullable', 'date', 'after_or_equal:TanggalMulai'],
            'JenisLiburID' => ['required', 'string', 'exists:jenislibur,JenisLiburID'],
            'TidakAdaKuliah' => ['required', 'in:Y,N'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
