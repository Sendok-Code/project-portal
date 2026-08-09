<?php

namespace App\Http\Controllers;

use App\Models\Cicilan;
use App\Models\Khs;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing self-service billing view — read-only (payment is still
 * staff-entered via PembayaranController). Legacy's own student-facing
 * `mhsw/tagihan.php` rendered no itemized detail at all; this is a
 * deliberate improvement rather than a straight port.
 */
class TagihanMhswController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $khs = Khs::where('MhswID', $mhsw->MhswID)->orderByDesc('TahunID')->get();

        return view('tagihan-mhsw.index', compact('mhsw', 'khs'));
    }

    public function show(string $tahunId): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $tagihan = Tagihan::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')
            ->with('bipotNama')->orderBy('BIPOTNamaID')->get();

        $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();

        $cicilan = Cicilan::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')
            ->orderBy('Urutan')->get();

        return view('tagihan-mhsw.show', compact('mhsw', 'tahunId', 'tagihan', 'khs', 'cicilan'));
    }
}
