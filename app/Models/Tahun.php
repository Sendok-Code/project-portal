<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tahun extends Model
{
    protected $table = 'tahun';
    protected $primaryKey = 'ID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'TahunID', 'KodeID', 'ProdiID', 'ProgramID', 'Nama',
        'TglKRSMulai', 'TglKRSSelesai', 'TglKRSOnlineMulai', 'TglKRSOnlineSelesai',
        'TglUbahKRSMulai', 'TglUbahKRSSelesai',
        'TglKuliahMulai', 'TglKuliahSelesai',
        'TglUTSMulai', 'TglUTSSelesai', 'TglUASMulai', 'TglUASSelesai',
        'TglBayarMulai', 'TglBayarSelesai', 'TglAutodebetSelesai', 'TglAutodebetSelesai2',
        'TglKembaliUangKuliah', 'TglNilai', 'TglCetakKSS1', 'TglCetakKSS2', 'TglAkhirKSS',
        'TglCuti', 'TglMundur', 'HanyaAngkatan',
        'ProsesBuka', 'ProsesIPK', 'ProsesTutup', 'SP', 'Catatan', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'TglKRSMulai' => 'date', 'TglKRSSelesai' => 'date',
            'TglKRSOnlineMulai' => 'date', 'TglKRSOnlineSelesai' => 'date',
            'TglUbahKRSMulai' => 'date', 'TglUbahKRSSelesai' => 'date',
            'TglKuliahMulai' => 'date', 'TglKuliahSelesai' => 'date',
            'TglUTSMulai' => 'date', 'TglUTSSelesai' => 'date',
            'TglUASMulai' => 'date', 'TglUASSelesai' => 'date',
            'TglBayarMulai' => 'date', 'TglBayarSelesai' => 'date',
            'TglAutodebetSelesai' => 'date', 'TglAutodebetSelesai2' => 'date',
            'TglKembaliUangKuliah' => 'date', 'TglNilai' => 'date',
            'TglCetakKSS1' => 'date', 'TglCetakKSS2' => 'date', 'TglAkhirKSS' => 'date',
            'TglCuti' => 'date', 'TglMundur' => 'date',
        ];
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    /**
     * The KRS registration window a student should be checked against: the
     * online self-service window if set, otherwise the general KRS window.
     * Mirrors legacy behaviour where TglKRSOnline* gates the student portal
     * while TglKRS* is the BAA/jurusan-side window.
     */
    public function krsWindowOpen(): bool
    {
        $mulai = $this->TglKRSOnlineMulai ?: $this->TglKRSMulai;
        $selesai = $this->TglUbahKRSSelesai ?: ($this->TglKRSOnlineSelesai ?: $this->TglKRSSelesai);

        if (! $mulai || ! $selesai) {
            return true;
        }

        $today = now()->startOfDay();

        return $today->gte($mulai->copy()->startOfDay()) && $today->lte($selesai->copy()->endOfDay());
    }

    /**
     * ID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('ID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Tahun $tahun) {
            if (is_null($tahun->ProsesIPK)) {
                $tahun->ProsesIPK = 0;
            }
        });
    }
}
