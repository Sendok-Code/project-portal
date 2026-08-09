<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Institution-level SKPI (Diploma Supplement) boilerplate text, bilingual
 * (ID/EN) — one row per institution (KodeID). Staff-editable master data;
 * seeded blank since real copy must come from academic affairs, not
 * invented here. Mirrors legacy `skpi_pt` table.
 */
class SkpiPt extends Model
{
    protected $table = 'skpi_pt';
    protected $primaryKey = 'KodeID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'KodeID', 'PembukaSKPI', 'PembukaSKPI_en', 'SK_PT', 'Nama', 'Nama_en',
        'SistemPendidikan', 'SistemPendidikan_en',
    ];

    /**
     * Every text column on this table is NOT NULL with no database
     * default — fill them with a neutral empty value on creation so
     * inserts don't fail before staff have entered the real copy.
     */
    protected static function booted(): void
    {
        static::saving(function (SkpiPt $skpiPt) {
            foreach (['PembukaSKPI', 'PembukaSKPI_en', 'SK_PT', 'Nama', 'Nama_en', 'SistemPendidikan', 'SistemPendidikan_en'] as $attribute) {
                if (blank($skpiPt->{$attribute})) {
                    $skpiPt->{$attribute} = '';
                }
            }
        });
    }
}
