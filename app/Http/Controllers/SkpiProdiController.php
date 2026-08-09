<?php

namespace App\Http\Controllers;

use App\Http\Requests\SkpiProdi\UpdateSkpiProdiRequest;
use App\Models\Prodi;
use App\Models\SkpiProdi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Program-level SKPI competency text — one row per Prodi. Staff fill this
 * in from academic affairs' real copy; this port only seeds/creates blank
 * rows on demand, never invented placeholder text.
 */
class SkpiProdiController extends Controller
{
    public function index(): View
    {
        return view('skpi-prodi.index', [
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
            'terisi' => SkpiProdi::pluck('ProdiID')->flip(),
        ]);
    }

    public function edit(Prodi $prodi): View
    {
        $skpiProdi = SkpiProdi::find($prodi->ProdiID) ?? new SkpiProdi(['ProdiID' => $prodi->ProdiID]);

        return view('skpi-prodi.edit', compact('prodi', 'skpiProdi'));
    }

    public function update(UpdateSkpiProdiRequest $request, Prodi $prodi): RedirectResponse
    {
        $skpiProdi = SkpiProdi::find($prodi->ProdiID);

        if ($skpiProdi) {
            $skpiProdi->update($request->validated());
        } else {
            SkpiProdi::create($request->validated() + ['ProdiID' => $prodi->ProdiID]);
        }

        return redirect()->route('skpi-prodi.edit', $prodi)->with('status', 'Teks SKPI program studi berhasil disimpan.');
    }
}
