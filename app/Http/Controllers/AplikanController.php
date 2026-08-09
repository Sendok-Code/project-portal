<?php

namespace App\Http\Controllers;

use App\Http\Requests\Aplikan\UpdateAplikanStatusRequest;
use App\Models\Aplikan;
use App\Models\PmbPeriod;
use App\Models\Prodi;
use App\Models\StatusAplikan;
use App\Models\StatusAplikanMhsw;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AplikanController extends Controller
{
    /**
     * The applicant intake list — the day-to-day working view for PMB staff.
     */
    public function index(Request $request): View
    {
        $aplikan = Aplikan::query()
            ->with(['statusAplikan', 'prodi', 'pmbPeriod'])
            ->where('NA', 'N')
            ->when($request->filled('PMBPeriodID'), fn ($q) => $q->where('PMBPeriodID', $request->string('PMBPeriodID')))
            ->when($request->filled('StatusAplikanID'), fn ($q) => $q->where('StatusAplikanID', $request->string('StatusAplikanID')))
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('Nama', 'like', $term)->orWhere('AplikanID', 'like', $term)->orWhere('NISN', 'like', $term));
            })
            ->orderByDesc('TanggalBuat')
            ->paginate(25)
            ->withQueryString();

        return view('aplikan.index', [
            'aplikan' => $aplikan,
            'pmbPeriod' => PmbPeriod::where('NA', 'N')->orderByDesc('Tahun')->get(),
            'statusAplikan' => StatusAplikan::orderBy('Urutan')->get(),
            'prodi' => Prodi::orderBy('Nama')->get(),
        ]);
    }

    public function show(Aplikan $aplikan): View
    {
        $aplikan->load(['statusAplikan', 'statusAwal', 'pmbPeriod', 'jalurMasuk', 'prodi', 'program', 'pmb', 'riwayatStatus.status']);

        return view('aplikan.show', [
            'aplikan' => $aplikan,
            'statusAplikan' => StatusAplikan::orderBy('Urutan')->get(),
        ]);
    }

    /**
     * Transition an applicant's status (e.g. registered -> verified ->
     * accepted), logging the change to StatusAplikanMhsw.
     */
    public function updateStatus(UpdateAplikanStatusRequest $request, Aplikan $aplikan): RedirectResponse
    {
        DB::transaction(function () use ($request, $aplikan) {
            $aplikan->update([
                'StatusAplikanID' => $request->string('StatusAplikanID'),
                'TanggalStatusAplikan' => now(),
            ]);

            $riwayat = new StatusAplikanMhsw([
                'KodeID' => $aplikan->KodeID,
                'TahunID' => $aplikan->pmbPeriod?->Tahun,
                'StatusAplikanID' => $request->string('StatusAplikanID'),
                'AplikanID' => $aplikan->AplikanID,
            ]);
            $riwayat->StatusAplikanMhswID = StatusAplikanMhsw::nextId();
            $riwayat->save();
        });

        return back()->with('status', 'Status aplikan berhasil diperbarui.');
    }
}
