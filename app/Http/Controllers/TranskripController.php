<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\Nilai;
use App\Models\Predikat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Official academic transcript (printable). Mirrors legacy
 * `baa/transkrip.php` (BuatIsiTranskrip0/BuatFooterTranskrip) — for every
 * MKKode, only the highest-scoring attempt counts ("Tinggi" logic), and the
 * IPK/predicate are computed from that best-attempt set.
 */
class TranskripController extends Controller
{
    public function show(Mhsw $mhsw): View
    {
        $mhsw->load(['prodi.fakultas', 'prodi.jenjang', 'program', 'penasehatAkademik']);

        return view('transkrip.show', $this->buildData($mhsw));
    }

    public function own(): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        $mhsw->load(['prodi.fakultas', 'prodi.jenjang', 'program', 'penasehatAkademik']);

        return view('transkrip.show', $this->buildData($mhsw));
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildData(Mhsw $mhsw): array
    {
        $terbaik = $this->bestAttempts($mhsw->MhswID);

        $gagalGrades = Nilai::where('ProdiID', $mhsw->ProdiID)->where('Lulus', 'N')->pluck('Nama');

        $sksTotal = (int) $terbaik->sum('SKS');
        $mutuTotal = (float) $terbaik->sum(fn ($k) => $k->SKS * $k->BobotNilai);
        $sksLulus = (int) $terbaik->reject(fn ($k) => $gagalGrades->contains($k->GradeNilai))->sum('SKS');
        $ipk = $sksLulus > 0 ? round($mutuTotal / $sksLulus, 2) : 0;

        $predikat = Predikat::where('ProdiID', $mhsw->ProdiID)
            ->where('IPKMin', '<=', $ipk)
            ->where('IPKMax', '>=', $ipk)
            ->value('Nama');

        return [
            'mhsw' => $mhsw,
            'matakuliah' => $terbaik->sortBy('MKKode')->values(),
            'sksTotal' => $sksTotal,
            'sksLulus' => $sksLulus,
            'mutuTotal' => $mutuTotal,
            'ipk' => $ipk,
            'predikat' => $predikat ?? '-',
        ];
    }

    protected function bestAttempts(string $mhswId): Collection
    {
        return Krs::where('MhswID', $mhswId)
            ->where('Final', 'Y')
            ->where('NA', 'N')
            ->whereNotNull('GradeNilai')
            ->where('GradeNilai', '!=', '')
            ->get()
            ->groupBy('MKKode')
            ->map(fn ($group) => $group->sortByDesc('BobotNilai')->first());
    }
}
