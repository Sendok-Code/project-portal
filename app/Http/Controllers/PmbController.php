<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pmb\UpdatePmbRequest;
use App\Models\Pmb;
use App\Models\PmbPeriod;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PmbController extends Controller
{
    /**
     * Confirmed PMB candidates — intended for BAA/PMB staff to track exam
     * results, document verification, and UKT (tuition tier) assignment.
     */
    public function index(Request $request): View
    {
        $pmb = Pmb::query()
            ->with(['prodi', 'pmbPeriod', 'jalurMasuk'])
            ->where('NA', 'N')
            ->when($request->filled('PMBPeriodID'), fn ($q) => $q->where('PMBPeriodID', $request->string('PMBPeriodID')))
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('LulusUjian'), fn ($q) => $q->where('LulusUjian', $request->string('LulusUjian')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('Nama', 'like', $term)->orWhere('PMBID', 'like', $term));
            })
            ->orderByDesc('TanggalBuat')
            ->paginate(25)
            ->withQueryString();

        return view('pmb.index', [
            'pmb' => $pmb,
            'pmbPeriod' => PmbPeriod::where('NA', 'N')->orderByDesc('Tahun')->get(),
            'prodi' => Prodi::orderBy('Nama')->get(),
        ]);
    }

    public function show(Pmb $pmb): View
    {
        $pmb->load(['aplikan', 'pmbPeriod', 'jalurMasuk', 'statusAwal', 'prodi', 'program', 'mahasiswa']);

        return view('pmb.show', compact('pmb'));
    }

    public function update(UpdatePmbRequest $request, Pmb $pmb): RedirectResponse
    {
        $pmb->update($request->validated());

        return redirect()->route('pmb.show', $pmb)->with('status', 'Data PMB berhasil diperbarui.');
    }
}
