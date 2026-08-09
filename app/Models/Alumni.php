<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A graduated student's alumni profile — populated by the "PRC Alumni"
 * batch after a Wisuda ceremony, then editable by the alumnus themself
 * (self-service) or BAA staff. Mirrors legacy `alumni` table.
 */
class Alumni extends Model
{
    protected $table = 'alumni';
    protected $primaryKey = 'MhswID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'MhswID', 'KodeID', 'Gelar', 'Alamat', 'Kota', 'KodePos', 'RT', 'RW', 'Propinsi', 'Negara',
        'Telepon', 'Handphone', 'Email', 'GolonganDarah', 'SudahBekerja', 'MasaTungguKerja',
        'GajiPertama', 'Penghargaan', 'DeskripsiSingkat', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TanggalBuat' => 'date',
            'TanggalEdit' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function pekerjaan()
    {
        return $this->hasMany(AlumniKerja::class, 'MhswID', 'MhswID')->where('NA', 'N')->orderByDesc('MulaiKerja');
    }

    protected static function booted(): void
    {
        static::saving(function (Alumni $alumni) {
            foreach (['GolonganDarah', 'Penghargaan', 'DeskripsiSingkat', 'Alamat', 'Kota', 'KodePos', 'RT', 'RW', 'Propinsi', 'Negara', 'Telepon', 'Handphone', 'Email', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($alumni->{$attribute})) {
                    $alumni->{$attribute} = '';
                }
            }
            if (blank($alumni->KodeID)) {
                $alumni->KodeID = 'UBH';
            }
            if (blank($alumni->SudahBekerja)) {
                $alumni->SudahBekerja = 'N';
            }
            if (blank($alumni->NA)) {
                $alumni->NA = 'N';
            }
            if (is_null($alumni->GajiPertama)) {
                $alumni->GajiPertama = 0;
            }
            if (is_null($alumni->MasaTungguKerja)) {
                $alumni->MasaTungguKerja = 0;
            }
        });
    }
}
