<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mk';
    protected $primaryKey = 'MKID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KurikulumID', 'TempTahunID', 'NoUrut', 'KodeID', 'ProdiID', 'MKU', 'MBKM',
        'ProdiPengampuID', 'KonsentrasiID', 'MKKode', 'Nama', 'Nama_en', 'Singkatan',
        'Wajib', 'Responsi', 'JenisMKID', '_JenisMKID', 'JenisPilihanID', 'JenisKurikulumID',
        'JenisNilai', 'Sesi', 'Deskripsi', 'AdaResponsi', 'AdaTutorial', 'SKS', 'SKSTatapMuka',
        'SKSPraktikum', 'SKSPraktekLap', 'SKSMin', 'IPKMin', 'Silabus', 'SatuanAcara', 'BahanAjar',
        'Diktat', 'Penanggungjawab', 'Prasyarat', 'TugasAkhir', 'PerSKS', 'Komprehensif',
        'PraktekKerja', 'KKN', 'MKSetara', 'Keterangan', 'NA', 'TempJenisPilihanID',
        'TempJenisMKID', 'TempJenisKurikulumID',
    ];

    protected function casts(): array
    {
        return [
            'MKU' => 'boolean',
            'MBKM' => 'boolean',
            'SKS' => 'integer',
            'IPKMin' => 'decimal:2',
        ];
    }

    public function kurikulum()
    {
        return $this->belongsTo(Kurikulum::class, 'KurikulumID', 'KurikulumID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'MKID', 'MKID');
    }

    /**
     * MKID is a plain bigint PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('MKID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (MataKuliah $mk) {
            foreach (['TempTahunID', '_JenisMKID', 'JenisNilai', 'Diktat', 'TempJenisPilihanID', 'TempJenisMKID', 'TempJenisKurikulumID', 'Nama_en', 'Singkatan'] as $attribute) {
                if (blank($mk->{$attribute})) {
                    $mk->{$attribute} = '';
                }
            }
            foreach (['MKU', 'MBKM'] as $attribute) {
                if (is_null($mk->{$attribute})) {
                    $mk->{$attribute} = false;
                }
            }
            foreach (['SKSTatapMuka', 'SKSPraktikum'] as $attribute) {
                if (is_null($mk->{$attribute})) {
                    $mk->{$attribute} = 0;
                }
            }
        });
    }
}
