<?php

namespace App\Http\Controllers;

use App\Http\Requests\BipotNama\StoreBipotNamaRequest;
use App\Http\Requests\BipotNama\UpdateBipotNamaRequest;
use App\Models\BipotNama;
use App\Models\Rekening;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Master catalog of fee-component names (SPP, Uang Pangkal, Denda, etc.)
 * referenced by BipotItem templates and Tagihan lines. Mirrors legacy
 * `bipotnama` management inside `_atur.masterbipot.php`.
 */
class BipotNamaController extends Controller
{
    public function index(): View
    {
        $bipotNama = BipotNama::where('NA', 'N')->orderBy('Urutan')->orderBy('Nama')->get();

        return view('bipot-nama.index', [
            'bipotNama' => $bipotNama,
            'rekening' => Rekening::orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreBipotNamaRequest $request): RedirectResponse
    {
        $item = new BipotNama($request->validated());
        $item->BIPOTNamaID = BipotNama::nextId();
        $item->save();

        return redirect()->route('bipot-nama.index')->with('status', 'Kategori biaya berhasil ditambahkan.');
    }

    public function update(UpdateBipotNamaRequest $request, BipotNama $bipotNama): RedirectResponse
    {
        $bipotNama->update($request->validated());

        return redirect()->route('bipot-nama.index')->with('status', 'Kategori biaya berhasil diperbarui.');
    }

    public function destroy(BipotNama $bipotNama): RedirectResponse
    {
        $bipotNama->update(['NA' => 'Y']);

        return redirect()->route('bipot-nama.index')->with('status', 'Kategori biaya berhasil dinonaktifkan.');
    }
}
