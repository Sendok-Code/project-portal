<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'JadwalID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'JadwalPar', 'JadwalRefID', 'JadwalSer', 'KodeID', 'EksekusiB', 'TahunID', 'ProdiID',
        'ProgramID', 'NamaKelas', 'MKID', 'JenisJadwalID', 'AdaResponsi', 'MKKode', 'Nama',
        'HariID', 'JamMulai', 'JamSelesai', 'TglMulai', 'TglSelesai', 'SKSAsli', 'SKS', 'SKSHonor',
        'DosenID', 'Kapasitas', 'RuangID', 'Penilaian', 'NoSurat', 'BiayaKhusus', 'Biaya',
        'NamaBiaya', 'TglSurat', 'Offline', 'NA', 'HP', 'Tugas1', 'Presensi', 'UTS', 'UAS',
        'RencanaKehadiran', 'Kehadiran', 'KehadiranMin', 'MaxAbsen',
    ];

    protected function casts(): array
    {
        return [
            'JamMulai' => 'datetime:H:i',
            'JamSelesai' => 'datetime:H:i',
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'Kapasitas' => 'integer',
            'JumlahMhswKRS' => 'integer',
        ];
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'MKID', 'MKID');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function tahun()
    {
        return $this->belongsTo(Tahun::class, 'TahunID', 'TahunID');
    }

    public function krs()
    {
        return $this->hasMany(Krs::class, 'JadwalID', 'JadwalID');
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'JadwalID', 'JadwalID');
    }

    /**
     * JadwalID is a plain bigint PK with no AUTO_INCREMENT (legacy schema),
     * so callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('JadwalID') ?? 0) + 1;
    }

    /**
     * The legacy `jadwal` table has several NOT NULL columns with no
     * database default. Fill them with a neutral empty value on creation
     * so inserts don't fail under strict SQL mode.
     */
    protected static function booted(): void
    {
        static::saving(function (Jadwal $jadwal) {
            foreach (['MeetingLink', 'id_kelas_kuliah', 'id_matkul', 'id_aktivitas_mengajar', 'error_akt_dosen', 'HP', 'NoSurat', 'ProgramID'] as $attribute) {
                if (blank($jadwal->{$attribute})) {
                    $jadwal->{$attribute} = '';
                }
            }
            foreach (['AktivitasPartisipatif', 'HasilProyek'] as $attribute) {
                if (is_null($jadwal->{$attribute})) {
                    $jadwal->{$attribute} = 0;
                }
            }
            if (is_null($jadwal->Diproses)) {
                $jadwal->Diproses = 0;
            }
            if (is_null($jadwal->TglSurat)) {
                $jadwal->TglSurat = now()->toDateString();
            }
        });
    }
}
