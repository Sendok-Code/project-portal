<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Master fee scheme (e.g. "SPP Ganjil 2026/2027") for a Tahun/Prodi/Program.
 * A scheme is made up of line-item templates — see BipotItem.
 */
class Bipot extends Model
{
    protected $table = 'bipot';
    protected $primaryKey = 'BIPOTID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'COAID', 'Nama', 'Tahun', 'Def', 'SP', 'KodeID', 'ProgramID', 'ProdiID', 'Catatan', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function items()
    {
        return $this->hasMany(BipotItem::class, 'BIPOTID', 'BIPOTID');
    }

    /**
     * BIPOTID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('BIPOTID') ?? 0) + 1;
    }
}
