<?php

namespace App\Http\Controllers;

use App\Models\Kompre;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * A lecturer's own Komprehensif exam assignments — schedule visibility
 * only (score entry stays staff-driven via KompreAdminController, same
 * division of labor as TA grading). New this session; legacy never gave
 * examiners their own schedule view either — `jur/caridosenkompre.php` is
 * a staff-side "search for an examiner" helper, not a dosen-facing page.
 */
class DosenKompreController extends Controller
{
    public function index(): View
    {
        $dosen = Auth::guard('dosen')->user();

        $kompre = Kompre::where('NA', 'N')
            ->where(function ($q) use ($dosen) {
                $q->where('DosenID', $dosen->Login)
                    ->orWhereHas('komponen', fn ($c) => $c->where('DosenID', $dosen->Login));
            })
            ->with([
                'mahasiswa',
                'komponen' => fn ($c) => $c->where('DosenID', $dosen->Login)->with('mataUji'),
            ])
            ->orderByDesc('TanggalUjian')
            ->get();

        return view('dosen.kompre.index', compact('dosen', 'kompre'));
    }
}
