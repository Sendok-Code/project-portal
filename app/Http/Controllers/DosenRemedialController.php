<?php

namespace App\Http\Controllers;

use App\Models\JadwalRemedial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * The lecturer-facing view of their own remedial (retake) classes — mirrors
 * DosenKelasController::index() but for JadwalRemedial. Grading/finalizing
 * a remedial class stays staff-only (RemedialController); this just gives
 * the lecturer enough visibility to find their class and record attendance
 * for it via DosenPresensiRemedialController.
 */
class DosenRemedialController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = Auth::guard('dosen')->user();

        $jadwalRemedial = JadwalRemedial::query()
            ->where('DosenID', $dosen->Login)
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->with('mataKuliah')
            ->withCount('peserta')
            ->orderByDesc('TahunID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('dosen.remedial.index', compact('jadwalRemedial', 'dosen'));
    }
}
