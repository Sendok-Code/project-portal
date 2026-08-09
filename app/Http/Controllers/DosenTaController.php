<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaBimbingan\StoreTaBimbinganRequest;
use App\Models\Ta;
use App\Models\TaBimbingan;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Lecturer-facing TA/Skripsi advisee list + supervision (bimbingan) log.
 * Mirrors legacy `jur/ta.bimbingan.php` restricted to the assigned advisor
 * — but also gives a Penguji/PengujiProposal (examiner) read-only
 * visibility into the TA they're assigned to examine, which the data model
 * already tracks (`Ta.Penguji`/`Ta.PengujiProposal`) but this controller
 * previously ignored entirely. Only an actual Pembimbing can add bimbingan
 * log entries — an examiner-only relationship doesn't grant that.
 */
class DosenTaController extends Controller
{
    public function index(): View
    {
        $dosen = Auth::guard('dosen')->user();

        $ta = Ta::where('NA', 'N')
            ->where(fn ($q) => $q->where('Pembimbing', $dosen->Login)
                ->orWhere('Pembimbing2', $dosen->Login)
                ->orWhere('Penguji', $dosen->Login)
                ->orWhere('PengujiProposal', $dosen->Login))
            ->with(['mahasiswa', 'statusLulus'])
            ->withCount('bimbingan')
            ->orderByDesc('TglDaftar')
            ->get()
            ->each(fn ($item) => $item->peranSaya = $this->peranDosen($item, $dosen->Login));

        return view('dosen.ta.index', compact('dosen', 'ta'));
    }

    public function show(Ta $ta): View
    {
        $dosen = Auth::guard('dosen')->user();
        $peranSaya = $this->peranDosen($ta, $dosen->Login);
        if (! $peranSaya) {
            throw new AuthorizationException;
        }

        $ta->load(['mahasiswa', 'dosenPembimbing', 'dosenPembimbing2', 'statusLulus', 'bimbingan']);
        $bisaBimbingan = in_array($peranSaya, ['Pembimbing 1', 'Pembimbing 2'], true);

        return view('dosen.ta.show', compact('dosen', 'ta', 'peranSaya', 'bisaBimbingan'));
    }

    public function storeBimbingan(StoreTaBimbinganRequest $request, Ta $ta): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($ta->Pembimbing !== $dosen->Login && $ta->Pembimbing2 !== $dosen->Login) {
            throw new AuthorizationException;
        }
        abort_if((float) $ta->BobotNilai != 0, 422, 'TA sudah dinilai, log bimbingan tidak dapat ditambah lagi.');

        $bimbingan = new TaBimbingan($request->validated());
        $bimbingan->TAID = $ta->TAID;
        $bimbingan->LoginBuat = $dosen->Login;
        $bimbingan->LoginEdit = $dosen->Login;
        $bimbingan->save();

        return back()->with('status', 'Log bimbingan berhasil disimpan.');
    }

    private function peranDosen(Ta $ta, string $login): ?string
    {
        return match (true) {
            $ta->Pembimbing === $login => 'Pembimbing 1',
            $ta->Pembimbing2 === $login => 'Pembimbing 2',
            $ta->Penguji === $login => 'Penguji',
            $ta->PengujiProposal === $login => 'Penguji Proposal',
            default => null,
        };
    }
}
