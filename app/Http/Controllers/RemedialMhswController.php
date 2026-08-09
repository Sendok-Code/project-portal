<?php

namespace App\Http\Controllers;

use App\Models\KrsRemedial;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * A student's own remedial (retake) enrollment status — new this session,
 * not a legacy port (legacy never gave students their own view of this;
 * `RemedialController`/`DosenRemedialController` only exist for staff/dosen).
 */
class RemedialMhswController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $krsRemedial = KrsRemedial::where('MhswID', $mhsw->MhswID)
            ->where('NA', 'N')
            ->with('jadwalRemedial')
            ->orderByDesc('TahunID')
            ->get();

        return view('remedial-mhsw.index', compact('krsRemedial', 'mhsw'));
    }
}
