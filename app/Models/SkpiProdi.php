<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Program-level SKPI (Diploma Supplement) competency/qualification text,
 * bilingual (ID/EN) — one row per Prodi. Staff-editable master data;
 * seeded blank since real copy must come from academic affairs. Mirrors
 * legacy `skpi_prodi` table.
 */
class SkpiProdi extends Model
{
    protected $table = 'skpi_prodi';
    protected $primaryKey = 'ProdiID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ProdiID', 'GelarLengkap', 'Gelar', 'PersyaratanPenerimaan', 'PersyaratanPenerimaan_en',
        'BahasaPengantar', 'BahasaPengantar_en', 'Nama', 'Nama_en',
        'JenisJenjangPendidikan', 'JenisJenjangPendidikan_en', 'KualifikasiKKNI',
        'JenjangLanjutan', 'JenjangLanjutan_en', 'KemampuanKerja', 'KemampuanKerja_en',
        'PenguasaanPengetahuan', 'PenguasaanPengetahuan_en', 'SikapKhusus', 'SikapKhusus_en',
        'LamaStudi',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    /**
     * Every text column on this table is NOT NULL with no database
     * default — fill them with a neutral empty value on creation so
     * inserts don't fail before staff have entered the real copy.
     */
    protected static function booted(): void
    {
        static::saving(function (SkpiProdi $skpiProdi) {
            foreach ([
                'GelarLengkap', 'Gelar', 'PersyaratanPenerimaan', 'PersyaratanPenerimaan_en',
                'BahasaPengantar', 'BahasaPengantar_en', 'Nama', 'Nama_en',
                'JenisJenjangPendidikan', 'JenisJenjangPendidikan_en', 'KualifikasiKKNI',
                'JenjangLanjutan', 'JenjangLanjutan_en', 'KemampuanKerja', 'KemampuanKerja_en',
                'PenguasaanPengetahuan', 'PenguasaanPengetahuan_en', 'SikapKhusus', 'SikapKhusus_en',
                'LamaStudi',
            ] as $attribute) {
                if (blank($skpiProdi->{$attribute})) {
                    $skpiProdi->{$attribute} = '';
                }
            }
        });
    }
}
