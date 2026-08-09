<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's Praktek Kerja (KP/PKL) registration — company/location,
 * academic supervisors (Pembimbing1/2), approval status, and final grade.
 * Simpler than TA/Skripsi (no seminar/defense step — legacy's
 * `praktekkerja_sidang` table is unused dead schema) but comparable to
 * Komprehensif's single-grade shape. Mirrors legacy `praktekkerja` table.
 */
class PraktekKerja extends Model
{
    protected $table = 'praktekkerja';
    protected $primaryKey = 'PraktekKerjaID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'TahunID', 'MhswID', 'KodeID', 'TglDaftar', 'TglMulai', 'TglSelesai', 'NamaPerusahaan',
        'AlamatPerusahaan', 'KotaPerusahaan', 'TeleponPerusahaan', 'NamaPekerjaan', 'Deskripsi',
        'Pembimbing1', 'Pembimbing2', 'Keterangan', 'StatusLulusID', 'Lulus', 'GradeNilai',
        'BobotNilai', 'LoginBuat', 'LoginEdit', 'Status', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TglDaftar' => 'date',
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'BobotNilai' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function dosenPembimbing1()
    {
        return $this->belongsTo(Dosen::class, 'Pembimbing1', 'Login');
    }

    public function dosenPembimbing2()
    {
        return $this->belongsTo(Dosen::class, 'Pembimbing2', 'Login');
    }

    public function statusLulus()
    {
        return $this->belongsTo(StatusLulus::class, 'StatusLulusID', 'StatusLulusID');
    }

    protected static function booted(): void
    {
        static::saving(function (PraktekKerja $item) {
            foreach (['NamaPerusahaan', 'AlamatPerusahaan', 'NamaPekerjaan', 'Pembimbing1', 'Pembimbing2', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            foreach (['Keterangan', 'StatusLulusID'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->Lulus)) {
                $item->Lulus = 'N';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
            if (is_null($item->Status)) {
                $item->Status = 0;
            }
            if (is_null($item->BobotNilai)) {
                $item->BobotNilai = 0;
            }
            if (is_null($item->KRSID)) {
                $item->KRSID = 0;
            }
            foreach (['TglMulai', 'TglSelesai', 'TglUjian'] as $attribute) {
                if (is_null($item->{$attribute})) {
                    $item->{$attribute} = '1970-01-01';
                }
            }
        });
    }
}
