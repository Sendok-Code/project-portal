<?php

namespace App\Http\Controllers;

use App\Http\Requests\Keskul\StoreXkulRequest;
use App\Models\XkulButir;
use App\Models\XkulUnsur;
use App\Models\Xkul;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing Keskul (co-curricular activity) self-report: submit a new
 * activity via the 4-level catalog cascade, view own submissions with
 * running point totals per status, and cancel a still-pending one. Mirrors
 * legacy `keskul/keskul.php` (student mode) + `keskul/keskul.edt.php`.
 */
class KeskulController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $xkul = Xkul::where('MhswID', $mhsw->MhswID)
            ->with(['unsur', 'subUnsur', 'subSubUnsur', 'butir'])
            ->orderByDesc('kes_pengajuan')
            ->get();

        $totalDisetujui = $xkul->where('kes_status', 1)->sum('kes_nilai');
        $totalDitolak = $xkul->where('kes_status', 2)->sum('kes_nilai');
        $totalProses = $xkul->where('kes_status', 0)->sum('kes_nilai');

        $unsur = XkulUnsur::where('NA', 'N')->with([
            'subUnsur' => fn ($q) => $q->where('NA', 0),
            'subUnsur.subSubUnsur' => fn ($q) => $q->where('NA', 0),
            'subUnsur.subSubUnsur.butir' => fn ($q) => $q->where('NA', 0),
        ])->orderBy('Nama')->get();

        return view('keskul.index', compact('mhsw', 'xkul', 'totalDisetujui', 'totalDitolak', 'totalProses', 'unsur'));
    }

    public function store(StoreXkulRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        $butir = XkulButir::findOrFail($request->integer('kes_butir'));

        $bulan = (int) now()->format('n');

        $xkul = new Xkul($request->validated());
        $xkul->MhswID = $mhsw->MhswID;
        $xkul->kes_nilai = $butir->Nilai;
        $xkul->kes_semester = $bulan >= 7 ? 1 : 2;
        $xkul->kes_tahunajaran = (int) now()->format('Y');
        $xkul->kes_status = 0;
        $xkul->save();

        return redirect()->route('keskul.index')->with('status', 'Kegiatan berhasil diajukan, menunggu persetujuan.');
    }

    public function destroy(Xkul $xkul): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($xkul->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_unless((int) $xkul->kes_status === 0, 422, 'Kegiatan yang sudah diproses tidak dapat dihapus.');

        $xkul->delete();

        return redirect()->route('keskul.index')->with('status', 'Pengajuan kegiatan berhasil dihapus.');
    }
}
