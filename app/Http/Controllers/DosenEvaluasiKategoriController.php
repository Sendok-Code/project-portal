<?php

namespace App\Http\Controllers;

use App\Http\Requests\DosenEvaluasiKategori\StoreDosenEvaluasiKategoriRequest;
use App\Http\Requests\DosenEvaluasiKategori\UpdateDosenEvaluasiKategoriRequest;
use App\Models\DosenEvaluasiKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DosenEvaluasiKategoriController extends Controller
{
    public function index(): View
    {
        $kategori = DosenEvaluasiKategori::withCount('butir')->orderBy('Nama')->paginate(25);

        return view('dosen-evaluasi-kategori.index', compact('kategori'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi-kategori.index');
    }

    public function store(StoreDosenEvaluasiKategoriRequest $request): RedirectResponse
    {
        DosenEvaluasiKategori::create($request->validated());

        return redirect()->route('dosen-evaluasi-kategori.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(DosenEvaluasiKategori $dosenEvaluasiKategori): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi-kategori.index');
    }

    public function update(UpdateDosenEvaluasiKategoriRequest $request, DosenEvaluasiKategori $dosenEvaluasiKategori): RedirectResponse
    {
        $dosenEvaluasiKategori->update($request->validated());

        return redirect()->route('dosen-evaluasi-kategori.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(DosenEvaluasiKategori $dosenEvaluasiKategori): RedirectResponse
    {
        abort_if($dosenEvaluasiKategori->butir()->exists(), 422, 'Kategori tidak dapat dihapus karena masih memiliki butir pertanyaan.');
        $dosenEvaluasiKategori->delete();

        return redirect()->route('dosen-evaluasi-kategori.index')->with('status', 'Kategori berhasil dihapus.');
    }
}
