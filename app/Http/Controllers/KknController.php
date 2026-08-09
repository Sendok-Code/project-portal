<?php

namespace App\Http\Controllers;

use App\Http\Requests\Kkn\StoreKknRequest;
use App\Models\Kkn;
use App\Models\KknNagari;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KknController extends Controller
{
    /**
     * The student's own KKN registration(s), plus the placements
     * (nagari) still open to register into.
     */
    public function index(Request $request): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $kkn = Kkn::where('MhswID', $mhsw->MhswID)
            ->where('NA', 'N')
            ->with(['lokasiNagari.dosen'])
            ->orderByDesc('TahunID')
            ->get();

        $nagariTersedia = KknNagari::where('NA', 'N')
            ->with('dosen')
            ->orderBy('Nama')
            ->get();

        return view('kkn.index', [
            'kkn' => $kkn,
            'nagariTersedia' => $nagariTersedia,
            'mhsw' => $mhsw,
        ]);
    }

    public function store(StoreKknRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        $sudahDaftar = Kkn::where('MhswID', $mhsw->MhswID)
            ->where('TahunID', $request->string('TahunID'))
            ->where('NA', 'N')
            ->exists();
        abort_if($sudahDaftar, 422, 'Anda sudah terdaftar KKN pada periode ini.');

        $nagari = KknNagari::findOrFail($request->integer('NagariID'));

        $kkn = new Kkn($request->validated());
        $kkn->KKN2ID = Kkn::nextId();
        $kkn->KKNID = $kkn->KKN2ID;
        $kkn->MhswID = $mhsw->MhswID;
        $kkn->TotalSKS = 4;
        $kkn->Nagari = $nagari->Nama ?? '';
        $kkn->DPL = $nagari->dosen->Nama ?? '';
        $kkn->KontakDPL = $nagari->dosen->Handphone ?? '';
        $kkn->save();

        return back()->with('status', 'Pendaftaran KKN berhasil disimpan.');
    }

    public function destroy(Kkn $kkn): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        if ($kkn->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_if($kkn->nilai_masuk, 422, 'Nilai KKN sudah masuk, pendaftaran tidak bisa dibatalkan.');

        $kkn->update(['NA' => 'Y']);

        return back()->with('status', 'Pendaftaran KKN berhasil dibatalkan.');
    }
}
