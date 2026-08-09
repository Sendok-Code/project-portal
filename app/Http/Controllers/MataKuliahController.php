<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataKuliah\StoreMataKuliahRequest;
use App\Http\Requests\MataKuliah\UpdateMataKuliahRequest;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MataKuliahController extends Controller
{
    public function index(Request $request): View
    {
        $mataKuliah = MataKuliah::query()
            ->with(['prodi', 'kurikulum'])
            ->where('NA', 'N')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('Nama', 'like', $term)->orWhere('MKKode', 'like', $term));
            })
            ->orderBy('MKKode')
            ->paginate(25)
            ->withQueryString();

        return view('matakuliah.index', [
            'mataKuliah' => $mataKuliah,
            'prodi' => Prodi::orderBy('Nama')->get(),
            'kurikulum' => Kurikulum::orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('matakuliah.index');
    }

    public function store(StoreMataKuliahRequest $request): RedirectResponse
    {
        $mataKuliah = DB::transaction(function () use ($request) {
            $mataKuliah = new MataKuliah($request->validated());
            $mataKuliah->MKID = MataKuliah::nextId();
            $mataKuliah->save();

            return $mataKuliah;
        });

        return redirect()->route('matakuliah.show', $mataKuliah)->with('status', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show(MataKuliah $mataKuliah): View
    {
        $mataKuliah->load(['prodi', 'kurikulum', 'jadwal.dosen']);

        return view('matakuliah.show', compact('mataKuliah'));
    }

    public function edit(MataKuliah $mataKuliah): RedirectResponse
    {
        return redirect()->route('matakuliah.index');
    }

    public function update(UpdateMataKuliahRequest $request, MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->update($request->validated());

        return redirect()->route('matakuliah.show', $mataKuliah)->with('status', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->update(['NA' => 'Y']);

        return redirect()->route('matakuliah.index')->with('status', 'Mata kuliah berhasil dinonaktifkan.');
    }
}
