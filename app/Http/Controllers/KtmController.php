<?php

namespace App\Http\Controllers;

use App\Models\Mhsw;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Printable student ID card (KTM). Mirrors legacy `baa/mhswbaru.ktm.php`.
 */
class KtmController extends Controller
{
    public function show(Mhsw $mhsw): View
    {
        $mhsw->load(['prodi.fakultas']);

        return view('ktm.show', compact('mhsw'));
    }

    /**
     * The student's own KTM — same view as the staff-facing show(), but
     * resolved from the authenticated mhsw guard instead of a route-bound
     * MhswID, same split as TranskripController::own()/show().
     */
    public function own(): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        $mhsw->load(['prodi.fakultas']);

        return view('ktm.show', compact('mhsw'));
    }
}
