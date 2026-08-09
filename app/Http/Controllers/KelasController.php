<?php

namespace App\Http\Controllers;

use App\Http\Requests\Kelas\StoreKelasRequest;
use App\Http\Requests\Kelas\UpdateKelasRequest;
use App\Models\Kelas;
use App\Models\Prodi;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $kelas = Kelas::query()
            ->with(['prodi', 'program'])
            ->withCount('mahasiswa')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->orderByDesc('TahunID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('kelas.index', [
            'kelas' => $kelas,
            'prodi' => Prodi::orderBy('Nama')->get(),
            'program' => Program::orderBy('Nama')->get(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('kelas.index');
    }

    public function store(StoreKelasRequest $request): RedirectResponse
    {
        $kelas = new Kelas($request->validated());
        $kelas->KelasID = Kelas::nextId();
        $kelas->save();

        return redirect()->route('kelas.index')->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas): RedirectResponse
    {
        return redirect()->route('kelas.index');
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $kelas->update($request->validated());

        return redirect()->route('kelas.index')->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        $kelas->update(['NA' => 'Y']);

        return redirect()->route('kelas.index')->with('status', 'Kelas berhasil dinonaktifkan.');
    }
}
