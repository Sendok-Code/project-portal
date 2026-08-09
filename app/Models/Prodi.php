<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';
    protected $primaryKey = 'ProdiID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ProdiID', 'KodeID', 'FakultasID', 'KodeLama', 'Urutan', 'Nama', 'Nama_en',
        'JenjangID', 'Gelar', 'GelarLengkap', 'ProdiDiktiID', 'Jurusan', 'NamaSesi',
        'Akreditasi', 'Telepon', 'Email', 'Pejabat', 'Jabatan', 'NIDN', 'NIP', 'Wakil',
        'DefSKS', 'TotalSKS', 'BatasStudi', 'JumlahSesi', 'Keterangan', 'NA',
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'FakultasID', 'FakultasID');
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class, 'JenjangID', 'JenjangID');
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'ProdiID', 'ProdiID');
    }

    public function konsentrasi()
    {
        return $this->hasMany(Konsentrasi::class, 'ProdiID', 'ProdiID');
    }

    public function kurikulum()
    {
        return $this->hasMany(Kurikulum::class, 'ProdiID', 'ProdiID');
    }

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'ProdiID', 'ProdiID');
    }

    /**
     * The legacy `prodi` table has many NOT NULL columns with no database
     * default that aren't exposed on the admin form. Fill them with a
     * neutral empty value on creation so inserts don't fail under strict
     * SQL mode.
     */
    protected static function booted(): void
    {
        static::saving(function (Prodi $prodi) {
            $stringDefaults = [
                'KodeLama', 'GelarLengkap', 'Jurusan', 'SemesterAwalID', 'NIDN', 'NIP', 'Wakil',
                'FormatNIMBeasiswa', 'id_prodi', 'ProspekLulusan', 'FileAkreditasi', 'FileAkreditasi2',
                'Video1', 'Video2', 'StringAkreditasi1', 'StringAkreditasi2', 'WAGRPL', 'Form01', 'Form03',
                'JenjangID', 'Gelar', 'Pejabat', 'Jabatan',
            ];
            foreach ($stringDefaults as $attribute) {
                if (blank($prodi->{$attribute})) {
                    $prodi->{$attribute} = '';
                }
            }
            if (blank($prodi->Email)) {
                $prodi->Email = '';
            }
            foreach (['DefSKSPraktek', 'Urutan', 'TotalSKS', 'BatasStudi'] as $attribute) {
                if (is_null($prodi->{$attribute})) {
                    $prodi->{$attribute} = 0;
                }
            }
            if (is_null($prodi->TanggalPendirian)) {
                $prodi->TanggalPendirian = now()->toDateString();
            }
        });
    }
}
