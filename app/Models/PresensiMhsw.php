<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per student per class session. `Nilai` is copied from the chosen
 * `JenisPresensi.Nilai` at the time it's set, so a later edit to the catalog
 * doesn't retroactively change already-recorded attendance.
 */
class PresensiMhsw extends Model
{
    protected $table = 'presensimhsw';
    protected $primaryKey = 'PresensiMhswID';
    public $timestamps = false;

    protected $fillable = ['JadwalID', 'KRSID', 'PresensiID', 'MhswID', 'JenisPresensiID', 'Nilai', 'NA'];

    public function jenisPresensi()
    {
        return $this->belongsTo(JenisPresensi::class, 'JenisPresensiID', 'JenisPresensiID');
    }

    public function krs()
    {
        return $this->belongsTo(Krs::class, 'KRSID', 'KRSID');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    protected static function booted(): void
    {
        static::saving(function (PresensiMhsw $presensiMhsw) {
            if (is_null($presensiMhsw->JawabanPolling)) {
                $presensiMhsw->JawabanPolling = 0;
            }
            if (blank($presensiMhsw->FileTugas)) {
                $presensiMhsw->FileTugas = '';
            }
        });
    }
}
