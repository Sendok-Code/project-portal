<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Maps to the legacy `session` table used by the old PHP portal to track
 * logged-in users. Kept around for interoperability while both systems
 * run side by side; the new app authenticates via Laravel's own session guard.
 */
class LegacySession extends Model
{
    protected $table = 'session';
    protected $primaryKey = 'sessionId';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['sessionId', 'user', 'LevelID', 'address', 'sessionTime', 'sessionStart'];
}
