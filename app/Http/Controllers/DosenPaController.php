<?php

namespace App\Http\Controllers;

use App\Models\Khs;
use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\Tahun;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Penasehat Akademik (academic advisor) portal for lecturers — advisee
 * roster and KRS validation. Mirrors legacy `dosen/pa.php` + `dosen/pa.nilaimhs.php`
 * + `dosen/pa.verify.sav.php`.
 */
class DosenPaController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = Auth::guard('dosen')->user();
        $tahunId = $request->string('TahunID')->toString() ?: (string) Tahun::max('TahunID');
        $q = $request->string('q')->toString();

        $advisees = Mhsw::query()
            ->where('PenasehatAkademik', $dosen->Login)
            ->where('StatusMhswID', 'A')
            ->with(['prodi'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(fn ($sub) => $sub->where('MhswID', 'like', "%{$q}%")->orWhere('Nama', 'like', "%{$q}%"));
            })
            ->orderBy('Nama')
            ->get();

        $khsByMhsw = Khs::where('TahunID', $tahunId)
            ->whereIn('MhswID', $advisees->pluck('MhswID'))
            ->get()
            ->keyBy('MhswID');

        // Default view (no search) mirrors the legacy filter: only show
        // students who have confirmed their KRS or already been processed.
        if ($q === '') {
            $advisees = $advisees->filter(function ($mhsw) use ($khsByMhsw) {
                $khs = $khsByMhsw->get($mhsw->MhswID);

                return $khs && ($khs->KonfirmasiKRS === 'Y' || $khs->SetujuPA === 'Y');
            })->values();
        }

        return view('dosen.pa.index', [
            'dosen' => $dosen,
            'advisees' => $advisees,
            'khsByMhsw' => $khsByMhsw,
            'tahunId' => $tahunId,
            'q' => $q,
        ]);
    }

    public function show(Khs $khs): View
    {
        $dosen = Auth::guard('dosen')->user();
        $mhsw = Mhsw::where('MhswID', $khs->MhswID)->firstOrFail();
        if ($mhsw->PenasehatAkademik !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $krs = Krs::where('KHSID', $khs->KHSID)->where('NA', 'N')
            ->with(['jadwal', 'mataKuliah', 'dosen'])
            ->orderBy('Nama')
            ->get();

        return view('dosen.pa.show', [
            'dosen' => $dosen,
            'mhsw' => $mhsw,
            'khs' => $khs,
            'krs' => $krs,
        ]);
    }

    public function update(Request $request, Khs $khs): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        $mhsw = Mhsw::where('MhswID', $khs->MhswID)->firstOrFail();
        if ($mhsw->PenasehatAkademik !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $validated = $request->validate([
            'Status' => ['required', 'in:Y,N'],
            'MaxSKS' => ['nullable', 'integer', 'min:0', 'max:24'],
            'Alasan' => ['nullable', 'string', 'max:255'],
        ]);

        $khs->SetujuPA = $validated['Status'];
        $khs->KonfirmasiKRS = 'N';
        $khs->Alasan = $validated['Alasan'] ?? '';
        $khs->ValidasiKe = (int) $khs->ValidasiKe + 1;
        if (! empty($validated['MaxSKS'])) {
            $khs->MaxSKS = $validated['MaxSKS'];
            $khs->Ignored = 'Y';
        }
        $khs->save();

        $pesan = $validated['Status'] === 'Y' ? 'KRS mahasiswa disetujui.' : 'KRS mahasiswa ditolak.';

        return redirect()->route('dosen.pa.index', ['TahunID' => $khs->TahunID])->with('status', $pesan);
    }
}
