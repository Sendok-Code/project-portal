<?php

namespace App\Http\Controllers;

use App\Models\Identitas;
use App\Models\Kompre;
use App\Models\NilaiKompre;
use App\Models\Pejabat;
use App\Models\Prodi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Printable Komprehensif exam documents — mirrors legacy
 * `jur/komprehensif.SK.penguji.php`, `komprehensif.undangan.php` (both
 * plain HTML-for-print, same pattern as TaDokumenController) and
 * `komprehensif.cetakjadwalperhari.php`, `komprehensif.cetakformulir.php`
 * (the only two documents across this whole document-generation effort
 * that legacy renders as true paginated PDF via FPDF — ported here to
 * dompdf, the first real PDF use in this Laravel port).
 *
 * `komprehensif.SK.penguji.php` is also the one legacy document with a
 * real stored surat number: it interpolates `kompre.NoSK` directly, which
 * the existing kompre-admin edit form already lets staff set — no new
 * numbering logic needed here.
 */
class KompreDokumenController extends Controller
{
    private function loadKompre(Kompre $kompre): Kompre
    {
        return tap($kompre)->load([
            'mahasiswa.prodi.fakultas', 'dosenKoordinator',
            'komponen' => fn ($q) => $q->orderBy('KompreMataUjiID'),
            'komponen.mataUji', 'komponen.dosenPenguji',
        ]);
    }

    public function skPenguji(Kompre $kompre): View
    {
        return view('kompre-dokumen.sk-penguji', [
            'kompre' => $this->loadKompre($kompre),
            'identitas' => Identitas::first(),
        ]);
    }

    public function undangan(Kompre $kompre): View
    {
        return view('kompre-dokumen.undangan', [
            'kompre' => $this->loadKompre($kompre),
            'identitas' => Identitas::first(),
        ]);
    }

    /**
     * Daily exam-schedule PDF across every Kompre scheduled for one date —
     * a cross-student report, not tied to a single registration. Legacy
     * branches per-Prodi on a `PilihanKompre` flag (per-subject examiners
     * vs. a single exam slot); this port always lists every KompreDosen
     * component row per student, which covers both shapes without the
     * extra branch (a single-slot Prodi simply has one component row).
     */
    public function cetakJadwalPerHari(Request $request): Response
    {
        $request->validate(['Tanggal' => ['required', 'date']]);
        $tanggal = $request->date('Tanggal');

        $kompre = Kompre::where('NA', 'N')
            ->whereDate('TanggalUjian', $tanggal)
            ->with(['mahasiswa.prodi', 'dosenKoordinator', 'komponen.mataUji', 'komponen.dosenPenguji'])
            ->orderBy('JamMulai')
            ->get();

        $pejabatKabaa = Pejabat::where('KodeJabatan', 'KABAA')->where('NA', 'N')->first();
        $pejabatKetua = Pejabat::where('KodeJabatan', 'KETUA')->where('NA', 'N')->first();

        $pdf = Pdf::loadView('kompre-dokumen.cetak-jadwal-per-hari', [
            'tanggal' => $tanggal,
            'kompre' => $kompre,
            'identitas' => Identitas::first(),
            'pejabatKabaa' => $pejabatKabaa,
            'pejabatKetua' => $pejabatKetua,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('jadwal-kompre-'.$tanggal->toDateString().'.pdf');
    }

    /**
     * Blank scoring-rubric PDF — no student data injected (legacy leaves
     * participant name/NIM blank for manual fill too), only the grade-scale
     * legend is filtered by ProdiID.
     */
    public function cetakFormulir(Request $request): Response
    {
        $request->validate(['ProdiID' => ['required', 'exists:prodi,ProdiID']]);

        $prodi = Prodi::findOrFail($request->string('ProdiID')->toString());
        $legenda = NilaiKompre::where('ProdiID', $prodi->ProdiID)->where('NA', 'N')->orderByDesc('NilaiMin')->get();

        $pdf = Pdf::loadView('kompre-dokumen.cetak-formulir', [
            'prodi' => $prodi,
            'legenda' => $legenda,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('formulir-kompre-'.$prodi->ProdiID.'.pdf');
    }
}
