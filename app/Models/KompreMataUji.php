<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A single examinable component of the Komprehensif exam for a prodi (e.g.
 * "Bidang Ilmu Wajib", "Bidang Ilmu Konsentrasi") — each gets its own
 * examiner/schedule/grade via KompreDosen. Mirrors legacy `komprematauji`.
 */
class KompreMataUji extends Model
{
    protected $table = 'komprematauji';
    protected $primaryKey = 'KompreMataUjiID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeKompre', 'Nama', 'KodeID', 'ProdiID', 'Keterangan', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    /**
     * KompreMataUjiID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KompreMataUjiID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (KompreMataUji $item) {
            foreach (['KodeKompre', 'Nama', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (blank($item->Keterangan)) {
                $item->Keterangan = '';
            }
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
        });
    }
}
