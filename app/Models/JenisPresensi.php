<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Attendance status catalog (Hadir/Sakit/Izin/Alpa) — each carries a point
 * value used to compute a student's attendance percentage. Legacy's own data
 * dump had no seed rows for this table; the values here (JenisPresensiSeeder)
 * are this port's own sensible defaults, not a copy of real legacy data.
 */
class JenisPresensi extends Model
{
    protected $table = 'jenispresensi';
    protected $primaryKey = 'JenisPresensiID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['JenisPresensiID', 'Nama', 'Nilai', 'Def', 'NA'];
}
