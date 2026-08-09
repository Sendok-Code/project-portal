<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * An admission entry pathway (e.g. regular, achievement-based, transfer)
 * with its own pricing, scoped to a Program.
 */
class JalurMasuk extends Model
{
    protected $table = 'jalurmasuk';
    protected $primaryKey = 'JalurID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['JalurID', 'ProgramID', 'Nama', 'Harga', 'NA'];

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function pmb()
    {
        return $this->hasMany(Pmb::class, 'JalurID', 'JalurID');
    }
}
