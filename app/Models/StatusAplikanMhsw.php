<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A status transition log entry for an applicant (keyed by AplikanID —
 * see Aplikan.AplikanID), tracking their movement through the PMB
 * workflow (e.g. registered -> tested -> accepted).
 */
class StatusAplikanMhsw extends Model
{
    protected $table = 'statusaplikanmhsw';
    protected $primaryKey = 'StatusAplikanMhswID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['KodeID', 'TahunID', 'StatusAplikanID', 'AplikanID', 'StatusMundur', 'NA'];

    public function status()
    {
        return $this->belongsTo(StatusAplikan::class, 'StatusAplikanID', 'StatusAplikanID');
    }

    public function aplikan()
    {
        return $this->belongsTo(Aplikan::class, 'AplikanID', 'AplikanID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('StatusAplikanMhswID') ?? 0) + 1;
    }
}
