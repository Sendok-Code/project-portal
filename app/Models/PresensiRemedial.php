<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per remedial class session — the remedial-class analog of
 * `Presensi`, but a much thinner legacy table (no Pertemuan/DosenID/Tipe;
 * see `PresensiRemedialMhsw` for the per-student half).
 */
class PresensiRemedial extends Model
{
    protected $table = 'presensiremedial';
    protected $primaryKey = 'PresensiRemedialID';
    public $incrementing = false;

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['JadwalRemedialID', 'Tanggal', 'JamMulai', 'JamSelesai', 'RuangID', 'Keterangan', 'NA', 'LoginBuat', 'LoginEdit'];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
        ];
    }

    public function jadwalRemedial()
    {
        return $this->belongsTo(JadwalRemedial::class, 'JadwalRemedialID', 'JadwalRemedialID');
    }

    public function mahasiswa()
    {
        return $this->hasMany(PresensiRemedialMhsw::class, 'PresensiRemedialID', 'PresensiRemedialID');
    }

    /**
     * PresensiRemedialID is a plain int PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('PresensiRemedialID') ?? 0) + 1;
    }
}
