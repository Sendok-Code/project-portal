<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Reference list of bridging-subject topics a Matrikulasi batch may cover
 * (e.g. "Bahasa Indonesia", "Pengantar Ilmu Prodi") — documentation/master
 * data only. Legacy's own `mhsw` table tracks just one aggregate
 * MatriNilai per student, not a per-subject score, so this list is not
 * joined into any grading calculation — it exists for staff reference when
 * planning what a batch's bridging curriculum covers.
 */
class MatriMataUji extends Model
{
    protected $table = 'matrimatauji';
    protected $primaryKey = 'MatriMataUjiID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'MatriMataUjiID', 'Nama', 'Keterangan', 'KodeID', 'NA',
    ];

    protected static function booted(): void
    {
        static::saving(function (MatriMataUji $item) {
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->Keterangan)) {
                $item->Keterangan = '';
            }
        });
    }
}
