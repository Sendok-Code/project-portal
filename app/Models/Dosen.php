<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Dosen extends Authenticatable
{
    protected $table = 'dosen';
    protected $primaryKey = 'Login';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $guarded = [
        'Login', 'Password', 'LevelID', 'LoginBuat', 'TanggalBuat', 'LoginEdit', 'TanggalEdit',
    ];

    protected $hidden = ['Password', 'email_vrf_code'];

    protected function casts(): array
    {
        return [
            'TanggalLahir' => 'date',
            'TanggalBuat' => 'datetime',
            'TanggalEdit' => 'datetime',
        ];
    }

    public function checkPassword(string $plain): bool
    {
        return hash_equals((string) $this->Password, md5($plain));
    }

    public function setPasswordAttribute(string $plain): void
    {
        $this->attributes['Password'] = md5($plain);
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'DosenID', 'Login');
    }

    public function kknNagari()
    {
        return $this->hasMany(KknNagari::class, 'DosenID', 'Login');
    }

    protected static function booted(): void
    {
        static::saving(function (Dosen $dosen) {
            $defaults = [
                'NIK', 'NIP', 'NUPN', 'NIRA', 'Fingerprint', 'HomebaseInduk', 'NIPPNS',
                'Foto', 'Gelar1', 'SemesterBekerja', 'SemesterBerhenti', 'email_vrf_code',
                'TempatLahir',
            ];
            foreach ($defaults as $attribute) {
                if (blank($dosen->{$attribute})) {
                    $dosen->{$attribute} = '';
                }
            }
        });
    }
}
