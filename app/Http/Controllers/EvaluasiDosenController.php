<?php

namespace App\Http\Controllers;

use App\Models\DosenEvaluasi;
use App\Models\DosenEvaluasiButir;
use App\Models\DosenEvaluasiHasil;
use App\Models\DosenEvaluasiRekap;
use App\Models\Krs;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Student-facing EDOM (Evaluasi Dosen oleh Mahasiswa) — evaluate the
 * lecturer's teaching for each course taken this term. Responses are
 * aggregated anonymously into DosenEvaluasiRekap; the raw per-question
 * answer (DosenEvaluasiHasil) is never surfaced back to the lecturer.
 * Mirrors legacy `mhsw/evaluasi.dosen.php`.
 */
class EvaluasiDosenController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        $periode = DosenEvaluasi::where('NA', 'N')->orderByDesc('TahunID')->first();

        $belumEvaluasi = collect();
        if ($periode) {
            $belumEvaluasi = Krs::where('MhswID', $mhsw->MhswID)
                ->where('TahunID', $periode->TahunID)
                ->where('NA', 'N')
                ->where('EvaluasiDosen', 'N')
                ->with(['mataKuliah', 'dosen'])
                ->orderBy('Nama')
                ->get();
        }

        return view('evaluasi-dosen.index', compact('mhsw', 'periode', 'belumEvaluasi'));
    }

    public function create(Krs $krs): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($krs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_if($krs->EvaluasiDosen === 'Y', 422, 'Anda sudah mengevaluasi matakuliah ini.');

        $periode = DosenEvaluasi::where('NA', 'N')->where('TahunID', $krs->TahunID)->firstOrFail();
        $butir = DosenEvaluasiButir::where('TahunID', $periode->TahunID)
            ->with('kategori')
            ->orderBy('KategoriID')
            ->orderBy('ButirID')
            ->get()
            ->groupBy(fn ($b) => $b->kategori->Nama ?? 'Lainnya');

        return view('evaluasi-dosen.create', compact('krs', 'butir'));
    }

    public function store(Request $request, Krs $krs): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($krs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_if($krs->EvaluasiDosen === 'Y', 422, 'Anda sudah mengevaluasi matakuliah ini.');

        $periode = DosenEvaluasi::where('NA', 'N')->where('TahunID', $krs->TahunID)->firstOrFail();
        $butirList = DosenEvaluasiButir::where('TahunID', $periode->TahunID)->orderBy('ButirID')->get();
        abort_if($butirList->isEmpty(), 422, 'Belum ada pertanyaan evaluasi untuk periode ini.');

        $jawaban = $request->array('jawaban');
        foreach ($butirList as $b) {
            abort_if(empty($jawaban[$b->ButirID]), 422, 'Semua pertanyaan wajib dijawab.');
        }

        DB::transaction(function () use ($jawaban, $butirList, $krs, $mhsw) {
            foreach ($butirList as $b) {
                DosenEvaluasiHasil::create([
                    'JadwalID' => $krs->JadwalID,
                    'ProdiID' => $mhsw->ProdiID,
                    'ButirID' => $b->ButirID,
                    'Jawaban' => (string) $jawaban[$b->ButirID],
                    'LoginBuat' => $mhsw->Login,
                ]);
            }

            $rekap = DosenEvaluasiRekap::firstOrCreate(
                ['JadwalID' => $krs->JadwalID],
                array_merge(['nMhsw' => 0], array_fill_keys(array_map(fn ($i) => "n{$i}", range(1, 28)), 0))
            );

            foreach ($butirList->values() as $i => $b) {
                if ($i >= 28) {
                    break; // the legacy rekap schema only has 28 fixed slots
                }
                $slot = 'n'.($i + 1);
                $skor = (float) $jawaban[$b->ButirID] * 0.20 * 4;
                $rekap->{$slot} = (float) $rekap->{$slot} + $skor;
            }
            $rekap->nMhsw = (int) $rekap->nMhsw + 1;
            $rekap->save();

            $krs->EvaluasiDosen = 'Y';
            $krs->save();
        });

        return redirect()->route('evaluasi-dosen.index')->with('status', 'Evaluasi dosen berhasil disimpan. Terima kasih atas partisipasi Anda.');
    }
}
