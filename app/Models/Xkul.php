<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's Keskul (co-curricular activity) submission. Point value
 * (`kes_nilai`) is a snapshot copied from the chosen XkulButir at submit
 * time — students never enter a point value themselves. Staff then
 * approve/reject (`kes_status`: 0=pending, 1=approved, 2=rejected) and
 * optionally flag it for SKPI inclusion. Mirrors legacy `xkul` table.
 */
class Xkul extends Model
{
    protected $table = 'xkul';
    protected $primaryKey = 'kes_id';
    public $timestamps = false;

    protected $fillable = [
        'MhswID', 'kes_semester', 'kes_tahunajaran', 'kes_kegiatan', 'kes_lokasi', 'kes_pelaksana',
        'kes_kegiatan_english', 'kes_lokasi_english', 'kes_pelaksana_english', 'kes_mulai', 'kes_selesai',
        'kes_pengajuan', 'kes_unsur', 'kes_subunsur', 'kes_subsubunsur', 'kes_butir', 'kes_nilai',
        'kes_alasan', 'kes_status', 'SKPI',
    ];

    protected function casts(): array
    {
        return [
            'kes_mulai' => 'date',
            'kes_selesai' => 'date',
            'kes_pengajuan' => 'datetime',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function unsur()
    {
        return $this->belongsTo(XkulUnsur::class, 'kes_unsur', 'UnsurID');
    }

    public function subUnsur()
    {
        return $this->belongsTo(XkulSubUnsur::class, 'kes_subunsur', 'SubUnsurID');
    }

    public function subSubUnsur()
    {
        return $this->belongsTo(XkulSubSubUnsur::class, 'kes_subsubunsur', 'SubSubUnsurID');
    }

    public function butir()
    {
        return $this->belongsTo(XkulButir::class, 'kes_butir', 'ButirID');
    }

    /**
     * Sum of approved (`kes_status=1`) points for a student — the figure
     * checked against the 60-point graduation clearance threshold.
     */
    public static function approvedPoints(string $mhswId): int
    {
        return (int) static::where('MhswID', $mhswId)->where('kes_status', 1)->sum('kes_nilai');
    }

    protected static function booted(): void
    {
        static::saving(function (Xkul $item) {
            foreach (['kes_kegiatan', 'kes_lokasi', 'kes_pelaksana', 'kes_kegiatan_english', 'kes_lokasi_english', 'kes_pelaksana_english', 'kes_file', 'kes_ip', 'kes_ip_opr', 'kes_alasan'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (is_null($item->kes_status)) {
                $item->kes_status = 0;
            }
            if (is_null($item->SKPI)) {
                $item->SKPI = 0;
            }
            if (is_null($item->Translated)) {
                $item->Translated = 0;
            }
            if (blank($item->SKPI_Kegiatan)) {
                $item->SKPI_Kegiatan = '';
            }
            if (blank($item->SKPI_Tempat)) {
                $item->SKPI_Tempat = '';
            }
            if (is_null($item->kes_pengajuan)) {
                $item->kes_pengajuan = now();
            }
        });
    }
}
