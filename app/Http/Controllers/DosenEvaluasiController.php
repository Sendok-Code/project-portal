<?php

namespace App\Http\Controllers;

use App\Http\Requests\DosenEvaluasi\StoreDosenEvaluasiRequest;
use App\Http\Requests\DosenEvaluasi\UpdateDosenEvaluasiRequest;
use App\Models\DosenEvaluasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DosenEvaluasiController extends Controller
{
    public function index(): View
    {
        $periode = DosenEvaluasi::withCount('butir')->orderByDesc('TahunID')->paginate(25);

        return view('dosen-evaluasi.index', compact('periode'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi.index');
    }

    public function store(StoreDosenEvaluasiRequest $request): RedirectResponse
    {
        DosenEvaluasi::create($request->validated());

        return redirect()->route('dosen-evaluasi.index')->with('status', 'Periode evaluasi dosen berhasil ditambahkan.');
    }

    public function edit(DosenEvaluasi $dosenEvaluasi): RedirectResponse
    {
        return redirect()->route('dosen-evaluasi.index');
    }

    public function update(UpdateDosenEvaluasiRequest $request, DosenEvaluasi $dosenEvaluasi): RedirectResponse
    {
        $dosenEvaluasi->update($request->validated());

        return redirect()->route('dosen-evaluasi.index')->with('status', 'Periode evaluasi dosen berhasil diperbarui.');
    }

    public function destroy(DosenEvaluasi $dosenEvaluasi): RedirectResponse
    {
        $dosenEvaluasi->update(['NA' => 'Y']);

        return redirect()->route('dosen-evaluasi.index')->with('status', 'Periode evaluasi dosen berhasil dinonaktifkan.');
    }
}
