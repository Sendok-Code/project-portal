<?php

namespace App\Http\Controllers;

use App\Http\Requests\Wisudawan\StoreWisudawanRequest;
use App\Models\Kompre;
use App\Models\Ta;
use App\Models\Wisuda;
use App\Models\Wisudawan;
use App\Models\WisudaPrasyarat;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WisudawanController extends Controller
{
    /**
     * The student's own wisuda (graduation) registration(s), plus the
     * graduation periods still open to register into.
     */
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $wisudawan = Wisudawan::where('MhswID', $mhsw->MhswID)
            ->with('wisuda')
            ->orderByDesc('TglDaftar')
            ->get();

        $wisudaTersedia = Wisuda::where('NA', 'N')
            ->whereNotIn('WisudaID', $wisudawan->pluck('WisudaID'))
            ->orderByDesc('TglWisuda')
            ->get();

        return view('wisudawan.index', compact('wisudawan', 'wisudaTersedia', 'mhsw'));
    }

    public function store(StoreWisudawanRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        $sudahDaftar = Wisudawan::where('MhswID', $mhsw->MhswID)
            ->where('WisudaID', $request->integer('WisudaID'))
            ->exists();
        abort_if($sudahDaftar, 422, 'Anda sudah terdaftar pada periode wisuda ini.');

        // A student never required to do TA/Kompre (no row at all) isn't
        // blocked — only one who started but hasn't finished yet.
        $taBelumLulus = Ta::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->where('Lulus', '!=', 'Y')->exists();
        abort_if($taBelumLulus, 422, 'TA/Skripsi Anda belum dinyatakan lulus. Selesaikan TA terlebih dahulu sebelum mendaftar wisuda.');

        $komprBelumLulus = Kompre::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->where('Lulus', '!=', 'Y')->exists();
        abort_if($komprBelumLulus, 422, 'Ujian Komprehensif Anda belum dinyatakan lulus. Selesaikan Kompre terlebih dahulu sebelum mendaftar wisuda.');

        $wisudawan = DB::transaction(function () use ($request, $mhsw) {
            $wisudawan = new Wisudawan($request->validated());
            $wisudawan->WisudawanID = Wisudawan::nextId();
            $wisudawan->KodeID = $mhsw->KodeID;
            $wisudawan->TahunID = $mhsw->TahunID ?? '';
            $wisudawan->MhswID = $mhsw->MhswID;
            $wisudawan->TglDaftar = now();
            $wisudawan->TglMulai = $mhsw->TanggalMasuk;
            $wisudawan->TglSelesai = now();
            $wisudawan->IPK = $mhsw->IPK;
            $wisudawan->save();

            return $wisudawan;
        });

        return redirect()->route('wisudawan.show', $wisudawan)->with('status', 'Pendaftaran wisuda berhasil disimpan.');
    }

    public function show(Wisudawan $wisudawan): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($wisudawan->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }

        $wisudawan->load('wisuda');

        $prasyarat = WisudaPrasyarat::where('NA', 'N')->orderBy('Nama')->get();
        $dipilih = array_filter(explode(',', (string) $wisudawan->Prasyarat));

        return view('wisudawan.show', compact('wisudawan', 'mhsw', 'prasyarat', 'dipilih'));
    }

    public function destroy(Wisudawan $wisudawan): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($wisudawan->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_if($wisudawan->Valid === 'Y', 422, 'Pendaftaran sudah divalidasi, tidak bisa dibatalkan.');

        $wisudawan->delete();

        return redirect()->route('wisudawan.index')->with('status', 'Pendaftaran wisuda berhasil dibatalkan.');
    }
}
