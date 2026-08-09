<?php

namespace App\Http\Requests\SkpiProdi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSkpiProdiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'GelarLengkap' => ['nullable', 'string', 'max:100'],
            'Gelar' => ['nullable', 'string', 'max:30'],
            'Nama' => ['nullable', 'string', 'max:150'],
            'Nama_en' => ['nullable', 'string', 'max:150'],
            'BahasaPengantar' => ['nullable', 'string', 'max:100'],
            'BahasaPengantar_en' => ['nullable', 'string', 'max:100'],
            'LamaStudi' => ['nullable', 'string', 'max:50'],
            'PersyaratanPenerimaan' => ['nullable', 'string'],
            'PersyaratanPenerimaan_en' => ['nullable', 'string'],
            'JenisJenjangPendidikan' => ['nullable', 'string'],
            'JenisJenjangPendidikan_en' => ['nullable', 'string'],
            'KualifikasiKKNI' => ['nullable', 'string'],
            'JenjangLanjutan' => ['nullable', 'string'],
            'JenjangLanjutan_en' => ['nullable', 'string'],
            'KemampuanKerja' => ['nullable', 'string'],
            'KemampuanKerja_en' => ['nullable', 'string'],
            'PenguasaanPengetahuan' => ['nullable', 'string'],
            'PenguasaanPengetahuan_en' => ['nullable', 'string'],
            'SikapKhusus' => ['nullable', 'string'],
            'SikapKhusus_en' => ['nullable', 'string'],
        ];
    }
}
