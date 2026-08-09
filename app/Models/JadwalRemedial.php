<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A remedial ("perbaikan nilai") offering for a single course — a
 * lightweight resit class distinct from the regular `jadwal` scheduler.
 * Students with a failing grade get enrolled into it (KrsRemedial), then
 * a single retake grade is recorded per student. Mirrors legacy
 * `jadwalremedial` table and `jur/remedial.edit.php`.
 */
class JadwalRemedial extends Model
{
    protected $table = 'jadwalremedial';
    protected $primaryKey = 'JadwalRemedialID';
    public $incrementing = false;

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'MKID', 'MKKode', 'Nama', 'SKS', 'SKSAsli', 'TglMulai', 'TglSelesai', 'TahunID',
        'ProdiID', 'ProgramID', 'Final', 'Gagal', 'CatatanGagal', 'NilaiGagal', 'NamaKelas',
        'JmlhMhsw', 'Kapasitas', 'DosenID', 'TglUjian', 'JamMulaiUjian', 'JamSelesaiUjian',
        'UjianRuangID', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'TglUjian' => 'date',
        ];
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'MKID', 'MKID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    public function peserta()
    {
        return $this->hasMany(KrsRemedial::class, 'JadwalRemedialID', 'JadwalRemedialID')->where('NA', 'N');
    }

    public function presensiRemedial()
    {
        return $this->hasMany(PresensiRemedial::class, 'JadwalRemedialID', 'JadwalRemedialID');
    }

    /**
     * JadwalRemedialID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('JadwalRemedialID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (JadwalRemedial $item) {
            foreach (['MKKode', 'Nama', 'TahunID', 'ProdiID', 'ProgramID', 'NilaiGagal', 'DosenID', 'NamaBiaya', 'UjianRuangID', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            foreach (['SKS', 'SKSAsli', 'RencanaKehadiran', 'Kehadiran', 'KehadiranMin', 'MaxAbsen', 'Biaya', 'JmlhMhsw', 'Kapasitas'] as $attribute) {
                if (is_null($item->{$attribute})) {
                    $item->{$attribute} = 0;
                }
            }
            foreach (['Final', 'Gagal', 'HargaStandar', 'BiayaKhusus', 'NA'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = 'N';
                }
            }
            foreach (['JamMulai', 'JamSelesai'] as $attribute) {
                if (is_null($item->{$attribute})) {
                    $item->{$attribute} = '00:00:00';
                }
            }
            if (is_null($item->Presensi)) {
                $item->Presensi = 0;
            }
            if (is_null($item->Ujian)) {
                $item->Ujian = 0;
            }
        });
    }
}
