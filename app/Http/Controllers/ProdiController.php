<?php

namespace App\Http\Controllers;

use App\Http\Requests\Prodi\StoreProdiRequest;
use App\Http\Requests\Prodi\UpdateProdiRequest;
use App\Models\Fakultas;
use App\Models\Jenjang;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdiController extends Controller
{
    public function index(Request $request): View
    {
        $prodi = Prodi::query()
            ->where('NA', 'N')
            ->with(['fakultas', 'jenjang'])
            ->when($request->filled('FakultasID'), fn ($q) => $q->where('FakultasID', $request->string('FakultasID')))
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('mahasiswa')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('prodi.index', [
            'prodi' => $prodi,
            'fakultas' => Fakultas::where('NA', 'N')->orderBy('Nama')->get(),
            'jenjang' => Jenjang::orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('prodi.index');
    }

    public function store(StoreProdiRequest $request): RedirectResponse
    {
        Prodi::create($request->validated());

        return redirect()->route('prodi.show', $request->string('ProdiID')->toString())->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function show(Prodi $prodi): View
    {
        $prodi->load(['fakultas', 'jenjang', 'konsentrasi', 'kurikulum']);

        return view('prodi.show', compact('prodi'));
    }

    public function edit(Prodi $prodi): RedirectResponse
    {
        return redirect()->route('prodi.index');
    }

    public function update(UpdateProdiRequest $request, Prodi $prodi): RedirectResponse
    {
        $prodi->update($request->validated());

        return redirect()->route('prodi.show', $prodi)->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi): RedirectResponse
    {
        $prodi->update(['NA' => 'Y']);

        return redirect()->route('prodi.index')->with('status', 'Program studi berhasil dinonaktifkan.');
    }
}
