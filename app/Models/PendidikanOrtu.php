<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendidikanOrtu extends Model
{
    protected $table = 'pendidikanortu';
    protected $primaryKey = 'Pendidikan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Pendidikan', 'Nama', 'NA'];
}
