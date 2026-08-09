<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A scheduled UTS (mid-term exam) session for one class (Jadwal) — date,
 * time, room. Students taking that Jadwal are linked here via
 * Krs.JadwalUTSID once scheduled. Mirrors legacy `jadwaluts` table /
 * `jur/uts.php`.
 */
class JadwalUts extends Model
{
    protected $table = 'jadwaluts';
    protected $primaryKey = 'JadwalUTSID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'TahunID', 'JadwalID', 'Tanggal', 'JamMulai', 'JamSelesai',
        'RuangID', 'Kapasitas', 'KolomUjian', 'DosenID', 'JadwalRefID',
        'JumlahMhsw', 'Final', 'NA', 'Status',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
            'JamMulai' => 'datetime:H:i',
            'JamSelesai' => 'datetime:H:i',
        ];
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'JadwalID', 'JadwalID');
    }

    protected static function booted(): void
    {
        static::saving(function (JadwalUts $ujian) {
            foreach (['RuangID', 'DosenID'] as $attribute) {
                if (blank($ujian->{$attribute})) {
                    $ujian->{$attribute} = '';
                }
            }
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($ujian->{$attribute})) {
                    $ujian->{$attribute} = 'system';
                }
            }
            if (blank($ujian->JadwalRefID)) {
                $ujian->JadwalRefID = '0';
            }
            if (is_null($ujian->Status)) {
                $ujian->Status = 0;
            }
        });
    }
}
