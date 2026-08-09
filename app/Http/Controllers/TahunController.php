<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tahun\StoreTahunRequest;
use App\Http\Requests\Tahun\UpdateTahunRequest;
use App\Models\Prodi;
use App\Models\Program;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TahunController extends Controller
{
    public function index(Request $request): View
    {
        $tahun = Tahun::query()
            ->with(['prodi', 'program'])
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), fn ($q) => $q->where('TahunID', 'like', '%'.$request->string('q').'%'))
            ->orderByDesc('TahunID')
            ->paginate(25)
            ->withQueryString();

        return view('tahun.index', [
            'tahun' => $tahun,
            'prodi' => Prodi::orderBy('Nama')->get(),
            'program' => Program::orderBy('Nama')->get(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('tahun.index');
    }

    public function store(StoreTahunRequest $request): RedirectResponse
    {
        $tahun = new Tahun($request->validated());
        $tahun->ID = Tahun::nextId();
        $tahun->save();

        return redirect()->route('tahun.index')->with('status', 'Tahun akademik berhasil ditambahkan.');
    }

    public function edit(Tahun $tahun): RedirectResponse
    {
        return redirect()->route('tahun.index');
    }

    public function update(UpdateTahunRequest $request, Tahun $tahun): RedirectResponse
    {
        $tahun->update($request->validated());

        return redirect()->route('tahun.index')->with('status', 'Tahun akademik berhasil diperbarui.');
    }

    public function destroy(Tahun $tahun): RedirectResponse
    {
        $tahun->update(['NA' => 'Y']);

        return redirect()->route('tahun.index')->with('status', 'Tahun akademik berhasil dinonaktifkan.');
    }
}
