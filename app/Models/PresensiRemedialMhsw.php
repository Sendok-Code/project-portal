<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per student per remedial class session — structurally identical
 * to `PresensiMhsw`, reusing the same shared `JenisPresensi` catalog.
 */
class PresensiRemedialMhsw extends Model
{
    protected $table = 'presensiremedialmhsw';
    protected $primaryKey = 'PresensiRemedialMhswID';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['JadwalRemedialID', 'KRSRemedialID', 'PresensiRemedialID', 'MhswID', 'JenisPresensiID', 'Nilai', 'NA'];

    public function jenisPresensi()
    {
        return $this->belongsTo(JenisPresensi::class, 'JenisPresensiID', 'JenisPresensiID');
    }

    public function krsRemedial()
    {
        return $this->belongsTo(KrsRemedial::class, 'KRSRemedialID', 'KRSRemedialID');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    /**
     * PresensiRemedialMhswID is a plain bigint PK with no AUTO_INCREMENT
     * (legacy schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('PresensiRemedialMhswID') ?? 0) + 1;
    }
}
