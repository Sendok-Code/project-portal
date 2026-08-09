<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'KRSID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    /**
     * Grade fields (NilaiAkhir, GradeNilai, BobotNilai, Final, Sah, UTS, UAS,
     * Tugas1-5, Presensi, Responsi) are intentionally excluded — those are only
     * ever written by the lecturer/BAA grading flow, never by the student
     * registering a course.
     */
    protected $fillable = [
        'KodeID', 'KHSID', 'MhswID', 'TahunID', 'JadwalID', 'MKID', 'MKKode', 'Nama',
        'SKS', 'DosenID', 'HargaStandar', 'Harga', 'StatusKRSID', 'RuangID', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'NilaiAkhir' => 'decimal:1',
            'BobotNilai' => 'decimal:2',
            'Responsi' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function khs()
    {
        return $this->belongsTo(Khs::class, 'KHSID', 'KHSID');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'JadwalID', 'JadwalID');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'MKID', 'MKID');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    public function presensiMhsw()
    {
        return $this->hasMany(PresensiMhsw::class, 'KRSID', 'KRSID');
    }

    /**
     * KRSID is a plain bigint PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KRSID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Krs $krs) {
            foreach (['JadwalUTSID', 'JadwalUASID'] as $attribute) {
                if (is_null($krs->{$attribute})) {
                    $krs->{$attribute} = 0;
                }
            }
            foreach (['RuangID', 'DosenID'] as $attribute) {
                if (blank($krs->{$attribute})) {
                    $krs->{$attribute} = '';
                }
            }
        });
    }
}
