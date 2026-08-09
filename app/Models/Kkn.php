<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's KKN (community service) participation record, including
 * placement (NagariID/Kabupaten/Kecamatan) and final scoring components.
 */
class Kkn extends Model
{
    protected $table = 'kkn';
    protected $primaryKey = 'KKN2ID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalDaftar';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KKNID', 'TahunID', 'MhswID', 'UkuranJaket', 'Status', 'NagariID', 'TotalSKS',
        'Kabupaten', 'Kecamatan', 'Nagari', 'DPL', 'KontakDPL', 'Korkab', 'NoKTP', 'Catatan',
        'Mentawai', 'PrefKabupaten', 'PrefTematik', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'LRK' => 'decimal:2',
            'GeneralTest' => 'decimal:2',
            'Disiplin' => 'decimal:2',
            'Pelaksanaan' => 'decimal:2',
            'Kerjasama' => 'decimal:2',
            'Responsi' => 'decimal:2',
            'LPK' => 'decimal:2',
            'NilaiAkhir' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    /**
     * Named lokasiNagari (not nagari) because PHP method names are
     * case-insensitive: a method called nagari() collides with the
     * `Nagari` column (free-text display name) and Eloquent's getAttribute()
     * would resolve $kkn->Nagari to this relation instead of the column.
     */
    public function lokasiNagari()
    {
        return $this->belongsTo(KknNagari::class, 'NagariID', 'NagariID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('KKN2ID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Kkn $kkn) {
            foreach (['DPL', 'KontakDPL', 'Korkab', 'KTM', 'KTP', 'NoKTP', 'PrefKabupaten', 'PrefTematik', 'MBKM', 'Sakit', 'Kabupaten', 'Kecamatan', 'Nagari'] as $attribute) {
                if (blank($kkn->{$attribute})) {
                    $kkn->{$attribute} = '';
                }
            }
            if (blank($kkn->Catatan)) {
                $kkn->Catatan = '';
            }
            if (blank($kkn->Status)) {
                $kkn->Status = 'A';
            }
            foreach (['LRK', 'GeneralTest', 'Disiplin', 'Pelaksanaan', 'Kerjasama', 'Responsi', 'LPK', 'NilaiAkhir'] as $attribute) {
                if (is_null($kkn->{$attribute})) {
                    $kkn->{$attribute} = 0;
                }
            }
            if (is_null($kkn->nilai_masuk)) {
                $kkn->nilai_masuk = 0;
            }
        });
    }
}
