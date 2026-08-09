<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One supervision/consultation session log entry. `Tipe` 1 = session was
 * with Pembimbing (advisor) 1, 2 = with Pembimbing 2. Mirrors legacy
 * `tabimbingan` / `jur/ta.bimbingan.edit.php`.
 */
class TaBimbingan extends Model
{
    protected $table = 'tabimbingan';
    protected $primaryKey = 'BimbinganID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['KodeID', 'TAID', 'TglBimbingan', 'Catatan', 'Tipe', 'NA', 'LoginBuat', 'LoginEdit'];

    protected function casts(): array
    {
        return [
            'TglBimbingan' => 'date',
        ];
    }

    public function ta()
    {
        return $this->belongsTo(Ta::class, 'TAID', 'TAID');
    }

    protected static function booted(): void
    {
        static::saving(function (TaBimbingan $bimbingan) {
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($bimbingan->{$attribute})) {
                    $bimbingan->{$attribute} = 'system';
                }
            }
        });
    }
}
