<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A scheduled UAS (final exam) session for one class (Jadwal) — structurally
 * identical to JadwalUts, just the final-exam counterpart. Students are
 * linked via Krs.JadwalUASID once scheduled. Mirrors legacy `jadwaluas`
 * table / `jur/uas.php`.
 */
class JadwalUas extends Model
{
    protected $table = 'jadwaluas';
    protected $primaryKey = 'JadwalUASID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'TahunID', 'JadwalID', 'Tanggal', 'JamMulai', 'JamSelesai',
        'RuangID', 'Kapasitas', 'KolomUjian', 'DosenID', 'JadwalRefID',
        'JumlahMhsw', 'Final', 'NA',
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
        static::saving(function (JadwalUas $ujian) {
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
        });
    }
}
