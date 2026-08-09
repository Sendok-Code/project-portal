<?php

namespace App\Http\Requests\Ruang;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRuangRequest extends FormRequest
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
            'RuangID' => ['required', 'string', 'max:20', Rule::unique('ruang', 'RuangID')],
            'RuangInduk' => ['nullable', 'string', 'max:12'],
            'Nama' => ['required', 'string', 'max:50'],
            'KampusID' => ['required', 'string', 'exists:kampus,KampusID'],
            'ProdiID' => ['nullable', 'string', 'exists:prodi,ProdiID'],
            'Lantai' => ['nullable', 'integer', 'min:0'],
            'Kapasitas' => ['nullable', 'integer', 'min:0'],
            'KapasitasUjian' => ['nullable', 'integer', 'min:0'],
            'KolomUjian' => ['nullable', 'integer', 'min:1'],
            'RuangKuliah' => ['required', 'in:Y,N'],
            'UntukUSM' => ['required', 'in:Y,N'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
