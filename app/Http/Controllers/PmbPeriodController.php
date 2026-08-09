<?php

namespace App\Http\Controllers;

use App\Http\Requests\PmbPeriod\StorePmbPeriodRequest;
use App\Http\Requests\PmbPeriod\UpdatePmbPeriodRequest;
use App\Models\PmbPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PmbPeriodController extends Controller
{
    public function index(): View
    {
        $pmbPeriod = PmbPeriod::query()
            ->where('NA', 'N')
            ->withCount('pmb')
            ->orderByDesc('Tahun')
            ->orderByDesc('Urutan')
            ->paginate(25);

        return view('pmbperiod.index', compact('pmbPeriod'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('pmbperiod.index');
    }

    public function store(StorePmbPeriodRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $id = $validated['PMBPeriodID'];
        unset($validated['PMBPeriodID']);

        $pmbPeriod = new PmbPeriod($validated);
        $pmbPeriod->PMBPeriodID = $id;
        $pmbPeriod->save();

        return redirect()->route('pmbperiod.show', $pmbPeriod)->with('status', 'Periode PMB berhasil ditambahkan.');
    }

    public function show(PmbPeriod $pmbPeriod): View
    {
        $pmbPeriod->loadCount('pmb');

        return view('pmbperiod.show', compact('pmbPeriod'));
    }

    public function edit(PmbPeriod $pmbPeriod): RedirectResponse
    {
        return redirect()->route('pmbperiod.index');
    }

    public function update(UpdatePmbPeriodRequest $request, PmbPeriod $pmbPeriod): RedirectResponse
    {
        $pmbPeriod->update($request->validated());

        return redirect()->route('pmbperiod.show', $pmbPeriod)->with('status', 'Periode PMB berhasil diperbarui.');
    }

    public function destroy(PmbPeriod $pmbPeriod): RedirectResponse
    {
        $pmbPeriod->update(['NA' => 'Y']);

        return redirect()->route('pmbperiod.index')->with('status', 'Periode PMB berhasil dinonaktifkan.');
    }
}
