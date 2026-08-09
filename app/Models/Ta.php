<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's thesis/final-project (TA/Skripsi) registration — one row per
 * student, carrying the whole lifecycle as columns (registration approval,
 * advisor assignment, seminar proposal/hasil scheduling, and final grade).
 * Mirrors legacy `jur/ta.*.php` and the central `ta` table.
 */
class Ta extends Model
{
    protected $table = 'ta';
    protected $primaryKey = 'TAID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'TahunID', 'KodeID', 'MhswID', 'NoSK', 'TglDaftar', 'TglMulai', 'TglSelesai',
        'TglUjian', 'JamUjian', 'Judul', 'Deskripsi', 'Pembimbing', 'Pembimbing2',
        'TglUjianProposal', 'JamUjianProposal', 'PengujiProposal', 'Penguji', 'Keterangan',
        'StatusLulusID', 'Lulus', 'GradeNilai', 'BobotNilai', 'NA', 'Status',
        'LoginBuat', 'LoginEdit', 'SKYudisium', 'TglSKYudisium',
    ];

    protected function casts(): array
    {
        return [
            'TglDaftar' => 'date',
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'TglUjian' => 'date',
            'TglUjianProposal' => 'date',
            'TglSKYudisium' => 'date',
            'BobotNilai' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    /**
     * Relation methods below are named distinctly from their matching
     * columns (`dosenPembimbing` vs. `Pembimbing`, etc.) — Eloquent
     * resolves `$model->Pembimbing` to a relation named `pembimbing()` via
     * camelCase matching before falling back to the raw attribute, which
     * causes an infinite/undefined-property error if the names collide.
     */
    public function dosenPembimbing()
    {
        return $this->belongsTo(Dosen::class, 'Pembimbing', 'Login');
    }

    public function dosenPembimbing2()
    {
        return $this->belongsTo(Dosen::class, 'Pembimbing2', 'Login');
    }

    public function dosenPenguji()
    {
        return $this->belongsTo(Dosen::class, 'Penguji', 'Login');
    }

    public function dosenPengujiProposal()
    {
        return $this->belongsTo(Dosen::class, 'PengujiProposal', 'Login');
    }

    public function statusLulus()
    {
        return $this->belongsTo(StatusLulus::class, 'StatusLulusID', 'StatusLulusID');
    }

    public function dosenTambahan()
    {
        return $this->hasMany(TaDosen::class, 'TAID', 'TAID');
    }

    public function bimbingan()
    {
        return $this->hasMany(TaBimbingan::class, 'TAID', 'TAID')->orderByDesc('TglBimbingan');
    }

    /**
     * Co-advisors (extra Pembimbing beyond the primary `Pembimbing` column).
     */
    public function coAdvisors()
    {
        return $this->dosenTambahan()->where('Tipe', 0)->where('NA', 'N');
    }

    /**
     * Examiner panel for Seminar Hasil / final defense (beyond `Penguji`).
     */
    public function panelHasil()
    {
        return $this->dosenTambahan()->where('Tipe', 1)->where('NA', 'N');
    }

    /**
     * Examiner panel for Seminar Proposal (beyond `PengujiProposal`).
     */
    public function panelProposal()
    {
        return $this->dosenTambahan()->where('Tipe', 2)->where('NA', 'N');
    }

    protected static function booted(): void
    {
        static::saving(function (Ta $ta) {
            foreach (['NoSK', 'Pembimbing', 'Pembimbing2', 'PengujiProposal', 'Penguji', 'Keterangan', 'StatusLulusID', 'GradeNilai', 'JalurSkripsiID', 'Pembimbing_1', 'Pembimbing_2', 'FileTA', 'SKYudisium'] as $attribute) {
                if (blank($ta->{$attribute})) {
                    $ta->{$attribute} = '';
                }
            }
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($ta->{$attribute})) {
                    $ta->{$attribute} = 'system';
                }
            }
            foreach (['TglUjian', 'TglUjianProposal', 'TglMulai', 'TglSelesai', 'TglSKYudisium'] as $attribute) {
                if (is_null($ta->{$attribute})) {
                    $ta->{$attribute} = '1970-01-01';
                }
            }
            if (is_null($ta->TanggalUpload)) {
                $ta->TanggalUpload = '1970-01-01 00:00:00';
            }
            foreach (['JamUjian', 'JamUjianProposal'] as $attribute) {
                if (blank($ta->{$attribute})) {
                    $ta->{$attribute} = '00:00:00';
                }
            }
        });
    }
}
