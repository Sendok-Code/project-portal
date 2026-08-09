<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's Komprehensif exam registration — header record carrying the
 * overall schedule, coordinating examiner, and final grade/pass status.
 * Detail per exam component lives in KompreDosen. Mirrors legacy `kompre`
 * table and `jur/komprehensif.*.php`.
 */
class Kompre extends Model
{
    protected $table = 'kompre';
    protected $primaryKey = 'KompreID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'TahunID', 'MhswID', 'KodeID', 'NoSK', 'TanggalDaftar', 'TanggalUjian', 'JamMulai',
        'JamSelesai', 'RuangID', 'DosenID', 'Keterangan', 'StatusLulusID', 'Lulus', 'Final',
        'NilaiRata', 'LoginBuat', 'LoginEdit', 'BiayaUlangID', 'Gagal', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TanggalDaftar' => 'date',
            'TanggalUjian' => 'date',
            'NilaiRata' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function dosenKoordinator()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    public function statusLulus()
    {
        return $this->belongsTo(StatusLulus::class, 'StatusLulusID', 'StatusLulusID');
    }

    public function komponen()
    {
        return $this->hasMany(KompreDosen::class, 'KompreID', 'KompreID')->where('NA', 'N');
    }

    /**
     * KompreID is a plain bigint PK with no AUTO_INCREMENT (legacy schema),
     * so callers must generate the next value themselves before creating.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KompreID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Kompre $kompre) {
            foreach (['NoSK', 'RuangID', 'DosenID', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($kompre->{$attribute})) {
                    $kompre->{$attribute} = '';
                }
            }
            if (blank($kompre->Keterangan)) {
                $kompre->Keterangan = '';
            }
            if (blank($kompre->KodeID)) {
                $kompre->KodeID = 'UBH';
            }
            if (blank($kompre->StatusLulusID)) {
                $kompre->StatusLulusID = '';
            }
            foreach (['Lulus', 'Final', 'Gagal', 'NA'] as $attribute) {
                if (blank($kompre->{$attribute})) {
                    $kompre->{$attribute} = 'N';
                }
            }
            if (is_null($kompre->NilaiRata)) {
                $kompre->NilaiRata = 0;
            }
            if (is_null($kompre->BiayaUlangID)) {
                $kompre->BiayaUlangID = 0;
            }
            if (is_null($kompre->JamMulai)) {
                $kompre->JamMulai = '00:00:00';
            }
            if (is_null($kompre->JamSelesai)) {
                $kompre->JamSelesai = '00:00:00';
            }
            if (is_null($kompre->TanggalUjian)) {
                $kompre->TanggalUjian = '1970-01-01';
            }
        });
    }
}
