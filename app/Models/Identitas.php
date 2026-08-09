<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Single-row institution identity/profile settings (name, address, logo,
 * accreditation, etc.) — there is no primary key in the legacy schema
 * because the table is designed to hold exactly one row.
 */
class Identitas extends Model
{
    protected $table = 'identitas';
    protected $primaryKey = 'Kode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Kode', 'KodeInstitusi', 'Yayasan', 'Nama', 'Jabatan', 'Pejabat', 'TglMulai',
        'Alamat1', 'Alamat2', 'Kota', 'KodePos', 'Telepon', 'Fax', 'Email', 'Website',
        'Portal', 'NoAkreditasi', 'NoAkta', 'TglAkta', 'NoSah', 'TglSah', 'Logo', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TglMulai' => 'date',
            'TglAkta' => 'date',
            'TglSah' => 'date',
        ];
    }

    /**
     * These blank-string defaults are applied on every save (not just
     * creation) because this singleton row keeps getting `update()`d
     * with form values that may be blank, and several legacy columns
     * are NOT NULL with no database default.
     */
    protected static function booted(): void
    {
        static::saving(function (Identitas $identitas) {
            if (blank($identitas->Kode)) {
                $identitas->Kode = 'UBH';
            }
            foreach (['KodeInstitusi', 'Yayasan', 'Jabatan', 'Pejabat', 'Portal', 'NoAkreditasi'] as $attribute) {
                if (blank($identitas->{$attribute})) {
                    $identitas->{$attribute} = '';
                }
            }
            if (is_null($identitas->TglMulai)) {
                $identitas->TglMulai = now()->toDateString();
            }
        });
    }
}
