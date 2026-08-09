<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per class session ("Pertemuan"). Legacy also carries per-session
 * honorarium (HonorDosenID/SKSHonor/Tunjangan*), online-lecture toggles, and
 * a quiz/polling feature (Pertanyaan/Pilihan1-5/JawabanPolling) — none of
 * that is in scope for this port, so those columns are left out of
 * $fillable and just given neutral defaults in booted() below.
 */
class Presensi extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'PresensiID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'JadwalID', 'Pertemuan', 'DosenID', 'Tanggal', 'JamMulai', 'JamSelesai',
        'Tipe', 'Catatan', 'SubCPMK', 'NA', 'LoginBuat', 'LoginEdit',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
        ];
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'JadwalID', 'JadwalID');
    }

    public function mahasiswa()
    {
        return $this->hasMany(PresensiMhsw::class, 'PresensiID', 'PresensiID');
    }

    protected static function booted(): void
    {
        static::saving(function (Presensi $presensi) {
            if (is_null($presensi->TanggalTugas)) {
                $presensi->TanggalTugas = now();
            }
            if (is_null($presensi->DosenID)) {
                $presensi->DosenID = '';
            }
            foreach (['BahanAjar', 'Instruksi', 'Pertanyaan', 'Pilihan1', 'Pilihan2', 'Pilihan3', 'Pilihan4', 'Pilihan5', 'Youtube'] as $attribute) {
                if (blank($presensi->{$attribute})) {
                    $presensi->{$attribute} = '';
                }
            }
        });
    }
}
