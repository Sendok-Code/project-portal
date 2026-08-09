<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A confirmed PMB candidate (created from an Aplikan once they register
 * formally — see Aplikan.PMBID), with USM/exam tracking and UKT (tuition
 * tier) scoring. Becomes an Mhsw once enrolled (Pmb.MhswID).
 */
class Pmb extends Model
{
    protected $table = 'pmb';
    protected $primaryKey = 'PMBID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $guarded = [
        'PMBID', 'Login', 'Password', 'LevelID', 'AplikanID',
        'LoginBuat', 'TanggalBuat', 'LoginEdit', 'TanggalEdit',
    ];

    protected $hidden = ['Password'];

    protected function casts(): array
    {
        return [
            'TanggalLahir' => 'date',
            'TanggalUjian' => 'date',
            'Diskon' => 'decimal:2',
        ];
    }

    public function aplikan()
    {
        return $this->hasOne(Aplikan::class, 'PMBID', 'PMBID');
    }

    public function pmbPeriod()
    {
        return $this->belongsTo(PmbPeriod::class, 'PMBPeriodID', 'PMBPeriodID');
    }

    public function jalurMasuk()
    {
        return $this->belongsTo(JalurMasuk::class, 'JalurID', 'JalurID');
    }

    public function statusAwal()
    {
        return $this->belongsTo(StatusAwal::class, 'StatusAwalID', 'StatusAwalID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    protected static function booted(): void
    {
        static::saving(function (Pmb $pmb) {
            $stringDefaults = [
                'Hint', 'Hobi', 'UkuranJaket', 'Foto', 'TanggalLahirIjazah', 'PenghasilanIbu',
                'SumberInfo', 'NamaPerusahaan', 'AlamatPerusahaan', 'TeleponPerusahaan',
                'JabatanPerusahaan', 'VirtualAccount', 'NISN', 'NIMAsalPT', 'JalurID',
            ];
            foreach ($stringDefaults as $attribute) {
                if (blank($pmb->{$attribute})) {
                    $pmb->{$attribute} = '';
                }
            }
            foreach (['PrestasiTambahan', 'HasilInterview'] as $attribute) {
                if (blank($pmb->{$attribute})) {
                    $pmb->{$attribute} = '';
                }
            }
            if (is_null($pmb->ValidasiBerkas)) {
                $pmb->ValidasiBerkas = 0;
            }
        });
    }
}
