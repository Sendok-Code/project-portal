<?php

namespace App\Http\Controllers;

use App\Models\DosenEvaluasiRekap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * A lecturer's own aggregate EDOM results, per class taught — new this
 * session (legacy never gave lecturers this either; EDOM results only
 * lived in staff/BP3M-side pages). `dosen_evaluasi_rekap` stores running
 * sums per question slot (n1..n28) plus a respondent count (nMhsw) —
 * individual student answers are never exposed, only these aggregates.
 */
class DosenEvaluasiHasilController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = Auth::guard('dosen')->user();
        $tahunId = $request->string('TahunID')->toString();

        $rekap = DosenEvaluasiRekap::whereHas('jadwal', function ($q) use ($dosen, $tahunId) {
            $q->where('DosenID', $dosen->Login)
                ->when($tahunId, fn ($q2) => $q2->where('TahunID', $tahunId));
        })
            ->with(['jadwal.mataKuliah'])
            ->get()
            ->map(function (DosenEvaluasiRekap $r) {
                $totalSkor = collect(range(1, 28))->sum(fn ($i) => (float) $r->{"n{$i}"});

                return (object) [
                    'jadwal' => $r->jadwal,
                    'nMhsw' => $r->nMhsw,
                    'rataRata' => $r->nMhsw > 0 ? round($totalSkor / $r->nMhsw, 2) : null,
                ];
            })
            ->sortByDesc(fn ($r) => $r->jadwal->TahunID ?? '')
            ->values();

        return view('dosen.evaluasi.index', compact('dosen', 'rekap', 'tahunId'));
    }
}
