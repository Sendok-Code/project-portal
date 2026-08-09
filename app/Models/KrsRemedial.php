<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's enrollment + retake grade within a JadwalRemedial offering.
 * Snapshots the original Krs/Khs row it's remediating so grading can later
 * compare "best of" against the original grade. Mirrors legacy
 * `krsremedial` table and `jur/remedial.dftmhsw.php` + `remedial.nilai.php`.
 */
class KrsRemedial extends Model
{
    protected $table = 'krsremedial';
    protected $primaryKey = 'KRSRemedialID';
    public $incrementing = false;

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'KRSID', 'KHSID', 'MhswID', 'TahunID', 'JadwalRemedialID', 'MKID', 'MKKode',
        'Nama', 'SKS', 'DosenID', 'RuangID', 'HargaStandar', 'Harga', 'Bayar', 'NilaiAkhir',
        'GradeNilai', 'BobotNilai', 'Final', 'Catatan', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'NilaiAkhir' => 'decimal:2',
            'BobotNilai' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function jadwalRemedial()
    {
        return $this->belongsTo(JadwalRemedial::class, 'JadwalRemedialID', 'JadwalRemedialID');
    }

    public function krsAsli()
    {
        return $this->belongsTo(Krs::class, 'KRSID', 'KRSID');
    }

    public function presensiRemedialMhsw()
    {
        return $this->hasMany(PresensiRemedialMhsw::class, 'KRSRemedialID', 'KRSRemedialID');
    }

    /**
     * KRSRemedialID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KRSRemedialID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (KrsRemedial $item) {
            if (blank($item->RuangID)) {
                $item->RuangID = '';
            }
            foreach (['KodeID'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = 'UBH';
                }
            }
            foreach (['Final', 'NA'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = 'N';
                }
            }
            if (blank($item->GradeNilai)) {
                $item->GradeNilai = '-';
            }
            foreach (['NilaiAkhir', 'BobotNilai', 'Presensi', '_Presensi', 'Ujian', 'Responsi'] as $attribute) {
                if (is_null($item->{$attribute})) {
                    $item->{$attribute} = 0;
                }
            }
        });
    }
}
