<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'FakultasID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'FakultasID', 'Nama', 'KodeID', 'Pejabat', 'Jabatan', 'Wakil', 'Alamat', 'Kota',
        'Propinsi', 'Telepon', 'Fax', 'Email', 'Website', 'Singkatan',
        'NamaLengkap', 'NamaLengkap_en', 'NIDN', 'Keterangan', 'NA',
    ];

    public function prodi()
    {
        return $this->hasMany(Prodi::class, 'FakultasID', 'FakultasID');
    }

    /**
     * The legacy `fakultas` table has many NOT NULL columns with no database
     * default that aren't exposed on the admin form. Fill them with a
     * neutral empty value on creation so inserts don't fail under strict
     * SQL mode.
     */
    protected static function booted(): void
    {
        static::saving(function (Fakultas $fakultas) {
            $stringDefaults = [
                'Pejabat', 'Jabatan', 'PejabatKeskul', 'JabatanKeskul', 'PejabatSKPembimbing',
                'JabatanSKPembimbing', 'PejabatSuratAktif', 'JabatanSuratAktif', 'NomorInduk',
                'NamaInduk', 'Wakil', 'Alamat', 'Kota', 'Propinsi', 'Telepon', 'Fax', 'Email',
                'Website', 'Singkatan', 'NamaLengkap', 'NamaLengkap_en', 'NIDN', 'FileProfil',
                'Video1', 'Video2',
            ];
            foreach ($stringDefaults as $attribute) {
                if (blank($fakultas->{$attribute})) {
                    $fakultas->{$attribute} = '';
                }
            }
        });
    }
}
