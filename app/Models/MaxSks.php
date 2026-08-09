<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Maximum-SKS-per-semester bracket lookup, keyed by IPS range (DariIP..SampaiIP)
 * per Prodi. Used when advancing a student to a new semester without an
 * explicit KRS-driven MaxSKS override. Read-only in the app for now — no
 * admin CRUD screen exists yet for this reference table.
 */
class MaxSks extends Model
{
    protected $table = 'maxsks';
    protected $primaryKey = 'MaxSKSID';
    public $timestamps = false;

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }
}
