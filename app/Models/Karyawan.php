<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

/**
 * A staff/employee account (table `karyawan`) — the single backing table
 * legacy uses for all non-dosen, non-mhsw logins (BAA, Keuangan, Jurusan,
 * Rektorat staff alike), differentiated only by `LevelID`. Mirrors legacy
 * `loginprc.php`'s staff branch, checked first in the unified login flow.
 */
class Karyawan extends Authenticatable
{
    protected $table = 'karyawan';
    protected $primaryKey = 'Login';
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'Nama', 'LevelID', 'Jabatan', 'Telephone', 'Handphone', 'Email',
        'Alamat', 'Kota', 'Propinsi', 'Negara', 'ProdiID', 'AksesAsset',
    ];

    protected $hidden = ['Password', 'token'];

    /**
     * Legacy stores this as `LEFT(PASSWORD(x),10)` (old MySQL PASSWORD(),
     * truncated to 10 chars) — a function MySQL 8 no longer has, and 10
     * chars of hash is too weak to carry forward regardless. This table has
     * zero legacy rows, so the Password column was widened (see migration
     * `alter_karyawan_widen_password_column`) to store a real bcrypt hash.
     */
    public function checkPassword(string $plain): bool
    {
        return Hash::check($plain, (string) $this->Password);
    }

    public function setPasswordAttribute(string $plain): void
    {
        $this->attributes['Password'] = Hash::make($plain);
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'LevelID', 'LevelID');
    }

    public function isSuperuser(): bool
    {
        return $this->level?->Superuser === 'Y';
    }

    protected static function booted(): void
    {
        static::saving(function (Karyawan $karyawan) {
            if (blank($karyawan->KodeID)) {
                $karyawan->KodeID = 'UBH';
            }
            foreach (['Telephone', 'Handphone', 'Email', 'Kota', 'Propinsi', 'Negara', 'ProdiID', 'AksesAsset', 'token', 'origin'] as $attribute) {
                if (blank($karyawan->{$attribute})) {
                    $karyawan->{$attribute} = '';
                }
            }
            if (blank($karyawan->NA)) {
                $karyawan->NA = 'N';
            }
            if (is_null($karyawan->akses_terakhir)) {
                $karyawan->akses_terakhir = now();
            }
        });
    }
}
