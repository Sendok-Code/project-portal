<?php

namespace App\Http\Controllers;

use App\Http\Requests\SkpiPt\UpdateSkpiPtRequest;
use App\Models\SkpiPt;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Institution-level SKPI boilerplate — a single-row settings record (one
 * per KodeID, this institution only ever has 'UBH'), mirrors
 * IdentitasController's singleton-edit pattern.
 */
class SkpiPtController extends Controller
{
    public function edit(): View
    {
        $skpiPt = SkpiPt::find('UBH') ?? new SkpiPt(['KodeID' => 'UBH']);

        return view('skpi-pt.edit', compact('skpiPt'));
    }

    public function update(UpdateSkpiPtRequest $request): RedirectResponse
    {
        $skpiPt = SkpiPt::find('UBH');

        if ($skpiPt) {
            $skpiPt->update($request->validated());
        } else {
            SkpiPt::create($request->validated() + ['KodeID' => 'UBH']);
        }

        return redirect()->route('skpi-pt.edit')->with('status', 'Teks SKPI institusi berhasil disimpan.');
    }
}
