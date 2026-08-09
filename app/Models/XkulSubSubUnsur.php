<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Third-level Keskul category, belongs to a SubUnsur. Mirrors legacy
 * `xkul_subsubunsur` table.
 */
class XkulSubSubUnsur extends Model
{
    protected $table = 'xkul_subsubunsur';
    protected $primaryKey = 'SubSubUnsurID';
    public $timestamps = false;

    protected $fillable = ['Nama', 'SubUnsurID', 'NA', 'English'];

    public function subUnsur()
    {
        return $this->belongsTo(XkulSubUnsur::class, 'SubUnsurID', 'SubUnsurID');
    }

    public function butir()
    {
        return $this->hasMany(XkulButir::class, 'SubSubUnsurID', 'SubSubUnsurID');
    }

    protected static function booted(): void
    {
        static::saving(function (XkulSubSubUnsur $item) {
            if (is_null($item->NA)) {
                $item->NA = 0;
            }
        });
    }
}
