<?php

namespace App\Http\Controllers;

use App\Http\Requests\DosenEvaluasiButir\StoreDosenEvaluasiButirRequest;
use App\Http\Requests\DosenEvaluasiButir\UpdateDosenEvaluasiButirRequest;
use App\Models\DosenEvaluasiButir;
use App\Models\DosenEvaluasiKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DosenEvaluasiButirController extends Controller
{
    public function index(Request $request): View
    {
        $butir = DosenEvaluasiButir::query()
            ->with('kategori')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->orderBy('TahunID')
            ->orderBy('KategoriID')
            ->paginate(25)
            ->withQueryString();

        return view('dosen-evaluasi-butir.index', [
            'butir' => $butir,
            'kategori' => DosenEvaluasiKategori::orderBy('Nama')->get(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi-butir.index');
    }

    public function store(StoreDosenEvaluasiButirRequest $request): RedirectResponse
    {
        DosenEvaluasiButir::create($request->validated());

        return redirect()->route('dosen-evaluasi-butir.index')->with('status', 'Butir pertanyaan berhasil ditambahkan.');
    }

    public function edit(DosenEvaluasiButir $dosenEvaluasiButir): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi-butir.index');
    }

    public function update(UpdateDosenEvaluasiButirRequest $request, DosenEvaluasiButir $dosenEvaluasiButir): RedirectResponse
    {
        $dosenEvaluasiButir->update($request->validated());

        return redirect()->route('dosen-evaluasi-butir.index')->with('status', 'Butir pertanyaan berhasil diperbarui.');
    }

    public function destroy(DosenEvaluasiButir $dosenEvaluasiButir): RedirectResponse
    {
        $dosenEvaluasiButir->delete();

        return redirect()->route('dosen-evaluasi-butir.index')->with('status', 'Butir pertanyaan berhasil dihapus.');
    }
}
