<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hidup extends Model
{
    protected $table = 'hidup';
    protected $primaryKey = 'Hidup';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Hidup', 'Nama', 'NA'];
}
