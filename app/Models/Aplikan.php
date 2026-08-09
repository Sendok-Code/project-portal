<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A prospective student's initial PMB registration (the "lead" stage of
 * admissions). Once confirmed/paid, a Pmb record is created for them
 * (Aplikan.PMBID -> Pmb.PMBID) with richer USM/exam tracking; once enrolled,
 * they become an Mhsw. This is the applicant intake table admin/PMB staff
 * work from day to day — not a public self-service registration model,
 * per the admin-side scope for this module.
 */
class Aplikan extends Model
{
    protected $table = 'aplikan';
    protected $primaryKey = 'AplikanID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $guarded = [
        'AplikanID', 'Login', 'Password', 'HashPassword', 'LevelID',
        'LoginBuat', 'TanggalBuat', 'LoginEdit', 'TanggalEdit',
    ];

    protected $hidden = ['Password', 'HashPassword'];

    protected function casts(): array
    {
        return [
            'TanggalLahir' => 'date',
            'TanggalUjian' => 'date',
            'VerifikasiFiles' => 'array',
            'NilaiRapor' => 'decimal:2',
        ];
    }

    public function statusAplikan()
    {
        return $this->belongsTo(StatusAplikan::class, 'StatusAplikanID', 'StatusAplikanID');
    }

    public function statusAwal()
    {
        return $this->belongsTo(StatusAwal::class, 'StatusAwalID', 'StatusAwalID');
    }

    public function pmbPeriod()
    {
        return $this->belongsTo(PmbPeriod::class, 'PMBPeriodID', 'PMBPeriodID');
    }

    public function jalurMasuk()
    {
        return $this->belongsTo(JalurMasuk::class, 'JalurID', 'JalurID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function pmb()
    {
        return $this->belongsTo(Pmb::class, 'PMBID', 'PMBID');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(StatusAplikanMhsw::class, 'AplikanID', 'AplikanID');
    }

    /**
     * The legacy `aplikan` table has many NOT NULL columns with no database
     * default. Fill them with a neutral empty value on creation so inserts
     * don't fail under strict SQL mode.
     */
    protected static function booted(): void
    {
        static::saving(function (Aplikan $aplikan) {
            $stringDefaults = [
                'PenghasilanAyah', 'PenghasilanIbu', 'BiayaStudi', 'PresenterID', 'Hobi', 'Foto',
                'NoIjazahPT', 'NoTranskripAsalPT', 'AkreditasiAsalPT', 'Ijazah', 'SumberInformasi',
                'id_refferal', 'Token', 'NISN', 'NIK', 'NIMAsalPT', 'TanggalLahirIjazah',
                'Kabupaten', 'PropinsiID', 'KabupatenID', 'Jurusan', 'JalurID',
            ];
            foreach ($stringDefaults as $attribute) {
                if (blank($aplikan->{$attribute})) {
                    $aplikan->{$attribute} = '';
                }
            }
            if (blank($aplikan->PrestasiTambahan)) {
                $aplikan->PrestasiTambahan = '';
            }
            foreach (['JumlahPelajaran', 'MataPelajaran'] as $attribute) {
                if (is_null($aplikan->{$attribute})) {
                    $aplikan->{$attribute} = 0;
                }
            }
        });
    }
}
