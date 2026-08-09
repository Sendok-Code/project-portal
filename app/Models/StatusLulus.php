<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Thesis-defense outcome category (e.g. "Lulus", "Lulus dengan Revisi",
 * "Tidak Lulus") — drives Ta.Lulus via the `Lulus` flag on the chosen row.
 * Read-only in the app for now — no admin CRUD screen exists yet.
 */
class StatusLulus extends Model
{
    protected $table = 'statuslulus';
    protected $primaryKey = 'StatusLulusID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['StatusLulusID', 'Nama', 'Lulus', 'Revisi', 'NA'];
}
