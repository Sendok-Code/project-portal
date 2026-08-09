<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A staff role (table `level`). `Superuser='Y'` grants unrestricted access
 * (mirrors legacy LevelID=1, which alone could manage other users via
 * `sysusr.php`); every other level is treated as a plain staff account with
 * access to the whole admin area — legacy's own access control for these
 * screens was scattered per-file `$_SESSION['_LevelID']==X` checks with no
 * centralized page-permission table (confirmed by reading `baa/`, `keu/`,
 * `sysusr.php`), so a fine-grained permission matrix here would be
 * fabricated, not ported. `TabelUser` is unused — `karyawan` is the only
 * staff-login table in the legacy schema (dosen/mhsw have their own guards).
 */
class Level extends Model
{
    protected $table = 'level';
    protected $primaryKey = 'LevelID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['Nama', 'Superuser', 'Tampak', 'Accounting', 'Simbol', 'NA'];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'LevelID', 'LevelID');
    }

    /**
     * LevelID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('LevelID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Level $level) {
            $level->TabelUser = 'karyawan';
            if (blank($level->Superuser)) {
                $level->Superuser = 'N';
            }
            if (blank($level->Tampak)) {
                $level->Tampak = 'Y';
            }
            if (blank($level->Accounting)) {
                $level->Accounting = 'N';
            }
            if (blank($level->NA)) {
                $level->NA = 'N';
            }
        });
    }
}
