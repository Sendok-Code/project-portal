<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A bridging-course batch (e.g. "Matrikulasi Ganjil 2026 Pindahan") that
 * transfer/pasca-sarjana students are assigned into before they can take
 * regular KRS. Unlike TA/Kompre, legacy tracks matrikulasi participation
 * directly on `mhsw` (MatriID/MatriHadir/MatriNilai) rather than through a
 * Jadwal/Krs-shaped enrollment — see MatrikulasiController. Legacy's own
 * `baa/matrikulasi*.php` source is ionCube-encoded and unreadable, so this
 * is a best-effort reconstruction from the DB schema alone, following this
 * port's own established staff-CRUD conventions rather than a verified 1:1
 * port — expect adjustments once staff exercise it against real cases.
 */
class Matrikulasi extends Model
{
    protected $table = 'matrikulasi';
    protected $primaryKey = 'MatriID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'Nama', 'KodeID', 'TahunID', 'KapasitasSekarang', 'KapasitasMaksimum', 'NA',
    ];

    public function peserta()
    {
        return $this->hasMany(Mhsw::class, 'MatriID', 'MatriID');
    }

    public function tahun()
    {
        return $this->belongsTo(Tahun::class, 'TahunID', 'TahunID');
    }

    /**
     * MatriID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('MatriID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Matrikulasi $matri) {
            if (blank($matri->KodeID)) {
                $matri->KodeID = 'UBH';
            }
            foreach (['KapasitasSekarang', 'KapasitasMaksimum'] as $attribute) {
                if (is_null($matri->{$attribute})) {
                    $matri->{$attribute} = 0;
                }
            }
        });
    }
}
