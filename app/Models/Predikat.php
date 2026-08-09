<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Graduation predicate (e.g. "Dengan Pujian") keyed by IPK bracket per Prodi.
 * Read-only in the app for now — no admin CRUD screen exists yet.
 */
class Predikat extends Model
{
    protected $table = 'predikat';
    protected $primaryKey = 'PredikatID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = ['KodeID', 'ProdiID', 'Nama', 'IPKMin', 'IPKMax', 'Keterangan', 'NA', 'Script'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    /**
     * PredikatID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('PredikatID') ?? 0) + 1;
    }
}
