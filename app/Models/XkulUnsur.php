<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Top-level Keskul (co-curricular activity) category, e.g. "Penalaran",
 * "Minat/Bakat", "Kesejahteraan", "Pengabdian". First level of the
 * 4-level cascading catalog (Unsur → SubUnsur → SubSubUnsur → Butir).
 * Mirrors legacy `xkul_unsur` table.
 */
class XkulUnsur extends Model
{
    protected $table = 'xkul_unsur';
    protected $primaryKey = 'UnsurID';
    public $timestamps = false;

    protected $fillable = ['Nama', 'NA'];

    public function subUnsur()
    {
        return $this->hasMany(XkulSubUnsur::class, 'UnsurID', 'UnsurID');
    }

    protected static function booted(): void
    {
        static::saving(function (XkulUnsur $item) {
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
        });
    }
}
