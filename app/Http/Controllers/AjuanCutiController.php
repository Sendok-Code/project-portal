<?php

namespace App\Http\Controllers;

use App\Http\Requests\AjuanCuti\StoreAjuanCutiRequest;
use App\Models\AjuanCuti;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing academic-leave (cuti) request. Mirrors legacy
 * `mhsw/ajuan_cuti.php`. The BAA-side approval/processing counterpart is
 * StatusCutiController.
 */
class AjuanCutiController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $ajuan = AjuanCuti::where('MhswID', $mhsw->MhswID)
            ->orderByDesc('TanggalBuat')
            ->get();

        $tahunId = $mhsw->TahunID;
        $tahun = Tahun::where('ProdiID', $mhsw->ProdiID)->where('NA', 'N')->orderByDesc('TahunID')->first();

        $bolehAjukan = in_array($mhsw->StatusMhswID, ['S', 'P', 'A'], true)
            && $tahun?->TglCuti
            && now()->lte($tahun->TglCuti->endOfDay())
            && ! $ajuan->contains(fn ($a) => $a->TahunID === $tahunId && $a->Diproses !== 'Y');

        return view('ajuan-cuti.index', [
            'mhsw' => $mhsw,
            'ajuan' => $ajuan,
            'tahun' => $tahun,
            'tahunId' => $tahunId,
            'bolehAjukan' => $bolehAjukan,
        ]);
    }

    public function store(StoreAjuanCutiRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        abort_unless(in_array($mhsw->StatusMhswID, ['S', 'P', 'A'], true), 422, 'Anda tidak tercatat sebagai mahasiswa aktif.');

        $tahunId = $request->string('TahunID')->toString();
        $tahun = Tahun::where('ProdiID', $mhsw->ProdiID)->where('NA', 'N')->orderByDesc('TahunID')->first();
        abort_if(! $tahun?->TglCuti || now()->gt($tahun->TglCuti->endOfDay()), 422, 'Bukan periode pengajuan cuti online.');

        $sudahAda = AjuanCuti::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->exists();
        abort_if($sudahAda, 422, 'Anda sudah mengajukan cuti untuk periode ini.');

        $ajuan = AjuanCuti::create([
            'MhswID' => $mhsw->MhswID,
            'ProdiID' => $mhsw->ProdiID,
            'ProgramID' => $mhsw->ProgramID,
            'TahunID' => $tahunId,
            'StatusMhswLama' => $mhsw->StatusMhswID,
            'StatusMhswID' => 'C',
            'LoginBuat' => $mhsw->Login,
            'LoginEdit' => $mhsw->Login,
        ]);

        return redirect()->route('ajuan-cuti.index')->with('status', 'Pengajuan cuti berhasil disimpan. Silakan cetak dan serahkan surat permohonan ke Bagian Akademik.');
    }
}
