<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One exam component's examiner assignment, schedule, and grade for a
 * Kompre registration — one row per active KompreMataUji, auto-seeded when
 * the student registers. Mirrors legacy `kompredosen` table.
 */
class KompreDosen extends Model
{
    protected $table = 'kompredosen';
    protected $primaryKey = 'KompreDosenID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KompreID', 'KodeID', 'KompreMataUjiID', 'DosenID', 'Tanggal', 'JamMulai', 'JamSelesai',
        'RuangID', 'Nilai', 'Lulus', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
            'Nilai' => 'decimal:2',
        ];
    }

    public function kompre()
    {
        return $this->belongsTo(Kompre::class, 'KompreID', 'KompreID');
    }

    public function mataUji()
    {
        return $this->belongsTo(KompreMataUji::class, 'KompreMataUjiID', 'KompreMataUjiID');
    }

    public function dosenPenguji()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    /**
     * KompreDosenID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KompreDosenID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (KompreDosen $item) {
            foreach (['RuangID', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (blank($item->DosenID)) {
                $item->DosenID = '';
            }
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->Lulus)) {
                $item->Lulus = 'N';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
            if (is_null($item->Nilai)) {
                $item->Nilai = 0;
            }
        });
    }
}
