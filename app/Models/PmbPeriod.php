<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * An admission cycle/batch (e.g. "Gelombang 1 2026"), defining the
 * registration, exam, interview, payment, and orientation date windows.
 */
class PmbPeriod extends Model
{
    protected $table = 'pmbperiod';
    protected $primaryKey = 'PMBPeriodID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'Nama', 'Tahun', 'Urutan', 'FormatNoAplikan', 'DigitNoAplikan',
        'FormatNoPMB', 'DigitNoPMB', 'TglMulai', 'TglSelesai', 'UjianMulai', 'UjianSelesai',
        'WawancaraMulai', 'WawancaraSelesai', 'BayarMulai', 'BayarSelesai', 'BahanPKKMBMulai',
        'BahanPKKMBSelesai', 'PKKMBMulai', 'PKKMBSelesai', 'TglMulaiKuliah', 'TelitiBayarProdi',
        'BiayaTesKesehatan', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'UjianMulai' => 'date',
            'UjianSelesai' => 'date',
            'WawancaraMulai' => 'date',
            'WawancaraSelesai' => 'date',
            'BayarMulai' => 'date',
            'BayarSelesai' => 'date',
            'TglMulaiKuliah' => 'date',
        ];
    }

    public function pmb()
    {
        return $this->hasMany(Pmb::class, 'PMBPeriodID', 'PMBPeriodID');
    }

    protected static function booted(): void
    {
        static::saving(function (PmbPeriod $period) {
            if (blank($period->FormatNoPMB)) {
                $period->FormatNoPMB = '';
            }
        });
    }
}
