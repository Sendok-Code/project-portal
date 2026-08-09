<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dosen\StoreDosenRequest;
use App\Http\Requests\Dosen\UpdateDosenRequest;
use App\Models\Dosen;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DosenController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = Dosen::query()
            ->with('prodi')
            ->where('NA', 'N')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('Nama', 'like', $term)->orWhere('NIDN', 'like', $term));
            })
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('dosen.index', [
            'dosen' => $dosen,
            'prodi' => Prodi::orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('dosen.index');
    }

    public function store(StoreDosenRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $plainPassword = $validated['password'];
        unset($validated['password']);

        $dosen = new Dosen($validated);
        $dosen->Login = $validated['Login'];
        $dosen->Password = $plainPassword;
        $dosen->save();

        return redirect()->route('dosen.show', $dosen)->with('status', 'Dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen): View
    {
        $dosen->load(['prodi', 'jadwal.mataKuliah', 'kknNagari']);

        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen): RedirectResponse
    {
        return redirect()->route('dosen.index');
    }

    public function update(UpdateDosenRequest $request, Dosen $dosen): RedirectResponse
    {
        $dosen->update($request->validated());

        return redirect()->route('dosen.show', $dosen)->with('status', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen): RedirectResponse
    {
        $dosen->update(['NA' => 'Y']);

        return redirect()->route('dosen.index')->with('status', 'Dosen berhasil dinonaktifkan.');
    }
}
