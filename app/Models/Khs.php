<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Khs extends Model
{
    protected $table = 'khs';
    protected $primaryKey = 'KHSID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'TahunID', 'KodeID', 'ProgramID', 'ProdiID', 'MhswID', 'StatusMhswID', 'Sesi', 'SKS',
        'IP', 'IPS', 'TotalSKS', 'JumlahMK', 'MaxSKS', 'Keterangan', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'IP' => 'decimal:2',
            'IPS' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function tahun()
    {
        return $this->belongsTo(Tahun::class, 'TahunID', 'TahunID');
    }

    public function krs()
    {
        return $this->hasMany(Krs::class, 'KHSID', 'KHSID');
    }

    /**
     * KHSID is a plain bigint PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KHSID') ?? 0) + 1;
    }

    /**
     * Recompute the cached Biaya/Potongan/Bayar/Tarik totals for a student's
     * term from the underlying Tagihan (bipotmhsw) and Pembayaran (bayarmhsw)
     * rows. Mirrors the legacy `HitungUlangBIPOTMhsw()` in keu/bayarmhsw.lib.php.
     * Call this after any Tagihan or Pembayaran change for the term.
     */
    public static function recalculateSaldo(string $mhswId, string $tahunId): ?self
    {
        $khs = static::where('MhswID', $mhswId)->where('TahunID', $tahunId)->first();
        if (! $khs) {
            return null;
        }

        $biaya = (int) Tagihan::where('MhswID', $mhswId)->where('TahunID', $tahunId)
            ->where('PMBMhswID', 1)->where('NA', 'N')->where('TrxID', 1)
            ->selectRaw('SUM(Jumlah * Besar) as total')->value('total');

        $potongan = (int) Tagihan::where('MhswID', $mhswId)->where('TahunID', $tahunId)
            ->where('PMBMhswID', 1)->where('NA', 'N')->where('TrxID', -1)
            ->selectRaw('SUM(Jumlah * Besar) as total')->value('total');

        $bayar = (int) Pembayaran::where('MhswID', $mhswId)->where('TahunID', $tahunId)
            ->where('PMBMhswID', 1)->where('NA', 'N')->where('TrxID', 1)
            ->sum('Jumlah');

        $tarik = (int) Pembayaran::where('MhswID', $mhswId)->where('TahunID', $tahunId)
            ->where('PMBMhswID', 1)->where('NA', 'N')->where('TrxID', -1)
            ->sum('Jumlah');

        $khs->forceFill(['Biaya' => $biaya, 'Potongan' => $potongan, 'Bayar' => $bayar, 'Tarik' => $tarik])->save();

        return $khs;
    }

    /**
     * Recompute a student's semester (IPS) and cumulative (IP) GPA plus SKS
     * totals from their graded Krs rows — mirrors the legacy KHS aggregation
     * that used to run inside the grade-upload batch job. Call this after
     * any Krs.BobotNilai/SKS change (regular grading or remedial grading).
     */
    public static function recomputeNilai(string $mhswId, string $tahunId): void
    {
        $khs = static::where('MhswID', $mhswId)->where('TahunID', $tahunId)->first();
        if (! $khs) {
            return;
        }

        $semester = Krs::where('MhswID', $mhswId)->where('TahunID', $tahunId)->where('NA', 'N')->get();
        $totalSksSemester = (int) $semester->sum('SKS');
        $totalBobotSemester = $semester->sum(fn ($k) => (float) $k->BobotNilai * $k->SKS);

        $semua = Krs::where('MhswID', $mhswId)->where('NA', 'N')->get();
        $totalSksKumulatif = (int) $semua->sum('SKS');
        $totalBobotKumulatif = $semua->sum(fn ($k) => (float) $k->BobotNilai * $k->SKS);

        $khs->SKS = $totalSksSemester;
        $khs->JumlahMK = $semester->count();
        $khs->IPS = $totalSksSemester > 0 ? round($totalBobotSemester / $totalSksSemester, 2) : 0;
        $ip = $totalSksKumulatif > 0 ? round($totalBobotKumulatif / $totalSksKumulatif, 2) : 0;
        $khs->IP = $ip;
        $khs->TotalSKS = $totalSksKumulatif;
        $khs->save();

        // The student record keeps a denormalized copy (IPK/TotalSKS) that
        // the KHS index page reads directly, so keep it in sync too.
        Mhsw::where('MhswID', $mhswId)->update(['IPK' => $ip, 'TotalSKS' => $totalSksKumulatif]);
    }

    protected static function booted(): void
    {
        static::saving(function (Khs $khs) {
            foreach (['Alasan', 'KeteranganBlok', 'BNI_VirtualAccount', 'BNI_Trx_ID'] as $attribute) {
                if (blank($khs->{$attribute})) {
                    $khs->{$attribute} = '';
                }
            }
            foreach (['ValidasiKe', 'MBKM'] as $attribute) {
                if (is_null($khs->{$attribute})) {
                    $khs->{$attribute} = 0;
                }
            }
        });
    }

    /**
     * Apply a StatusMhswID change to a student: update the Mhsw record, then
     * update the term's Khs row (or create the next semester's Khs — with
     * Sesi/MaxSKS advanced from the prior term — if none exists yet for this
     * TahunID). Mirrors legacy `baa/statusmhsw.php` / `baa/statuscuti.php`
     * `Simpan()`. When $cancelKrs is true (cuti/berhenti), the term's KRS
     * rows are marked NA='Y' so they no longer count academically.
     */
    public static function applyStatusChange(string $mhswId, string $tahunId, string $statusMhswId, bool $cancelKrs = false): self
    {
        Mhsw::where('MhswID', $mhswId)->update(['StatusMhswID' => $statusMhswId]);

        $khs = static::where('MhswID', $mhswId)->where('TahunID', $tahunId)->first();

        if ($khs) {
            $khs->StatusMhswID = $statusMhswId;
            $khs->save();

            if ($cancelKrs) {
                Krs::where('KHSID', $khs->KHSID)->update(['NA' => 'Y']);
            }

            return $khs;
        }

        $mhsw = Mhsw::where('MhswID', $mhswId)->first();
        $terakhir = static::where('MhswID', $mhswId)->orderByDesc('Sesi')->first();

        if ($terakhir) {
            $sesi = (int) $terakhir->Sesi + 1;
            $maxSks = (int) (MaxSks::where('ProdiID', $mhsw->ProdiID)
                ->where('DariIP', '<=', $terakhir->IPS)
                ->where('SampaiIP', '>=', $terakhir->IPS)
                ->value('SKS') ?? 0);
        } else {
            $sesi = 1;
            $maxSks = (int) ($mhsw->prodi->DefSKS ?? 0);
        }

        $khs = new self([
            'TahunID' => $tahunId,
            'KodeID' => $mhsw->KodeID,
            'ProgramID' => $mhsw->ProgramID,
            'ProdiID' => $mhsw->ProdiID,
            'MhswID' => $mhswId,
            'StatusMhswID' => $statusMhswId,
            'Sesi' => $sesi,
            'IP' => 0,
            'MaxSKS' => $maxSks,
        ]);
        $khs->KHSID = static::nextId();
        $khs->save();

        return $khs;
    }
}
