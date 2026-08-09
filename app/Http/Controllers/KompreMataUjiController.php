<?php

namespace App\Http\Controllers;

use App\Http\Requests\KompreMataUji\StoreKompreMataUjiRequest;
use App\Http\Requests\KompreMataUji\UpdateKompreMataUjiRequest;
use App\Models\KompreMataUji;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Master-data setup for Komprehensif exam components per prodi. Mirrors
 * legacy `jur/komprehensif.setup.php` + `komprehensif.setup.edit.php`.
 */
class KompreMataUjiController extends Controller
{
    public function index(Request $request): View
    {
        $mataUji = KompreMataUji::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->orderBy('ProdiID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('kompre-mata-uji.index', [
            'mataUji' => $mataUji,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreKompreMataUjiRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $item = new KompreMataUji($request->validated());
            $item->KompreMataUjiID = KompreMataUji::nextId();
            $item->save();
        });

        return redirect()->route('kompre-mata-uji.index')->with('status', 'Komponen ujian komprehensif berhasil ditambahkan.');
    }

    public function update(UpdateKompreMataUjiRequest $request, KompreMataUji $kompreMataUji): RedirectResponse
    {
        $kompreMataUji->update($request->validated());

        return redirect()->route('kompre-mata-uji.index')->with('status', 'Komponen ujian komprehensif berhasil diperbarui.');
    }

    public function destroy(KompreMataUji $kompreMataUji): RedirectResponse
    {
        $kompreMataUji->update(['NA' => 'Y']);

        return redirect()->route('kompre-mata-uji.index')->with('status', 'Komponen ujian komprehensif berhasil dinonaktifkan.');
    }
}
