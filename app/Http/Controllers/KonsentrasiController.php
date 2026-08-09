<?php

namespace App\Http\Controllers;

use App\Http\Requests\Konsentrasi\StoreKonsentrasiRequest;
use App\Http\Requests\Konsentrasi\UpdateKonsentrasiRequest;
use App\Models\Konsentrasi;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KonsentrasiController extends Controller
{
    public function index(Request $request): View
    {
        $konsentrasi = Konsentrasi::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('mahasiswa')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('konsentrasi.index', [
            'konsentrasi' => $konsentrasi,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('konsentrasi.index');
    }

    public function store(StoreKonsentrasiRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $konsentrasi = new Konsentrasi($request->validated());
            $konsentrasi->KonsentrasiID = Konsentrasi::nextId();
            $konsentrasi->save();
        });

        return redirect()->route('konsentrasi.index')->with('status', 'Konsentrasi berhasil ditambahkan.');
    }

    public function edit(Konsentrasi $konsentrasi): RedirectResponse
    {
        return redirect()->route('konsentrasi.index');
    }

    public function update(UpdateKonsentrasiRequest $request, Konsentrasi $konsentrasi): RedirectResponse
    {
        $konsentrasi->update($request->validated());

        return redirect()->route('konsentrasi.index')->with('status', 'Konsentrasi berhasil diperbarui.');
    }

    public function destroy(Konsentrasi $konsentrasi): RedirectResponse
    {
        $konsentrasi->update(['NA' => 'Y']);

        return redirect()->route('konsentrasi.index')->with('status', 'Konsentrasi berhasil dinonaktifkan.');
    }
}
