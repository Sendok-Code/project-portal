<?php

namespace App\Http\Controllers;

use App\Http\Requests\Fakultas\StoreFakultasRequest;
use App\Http\Requests\Fakultas\UpdateFakultasRequest;
use App\Models\Fakultas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FakultasController extends Controller
{
    public function index(Request $request): View
    {
        $fakultas = Fakultas::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('prodi')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('fakultas.index', compact('fakultas'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('fakultas.index');
    }

    public function store(StoreFakultasRequest $request): RedirectResponse
    {
        Fakultas::create($request->validated());

        return redirect()->route('fakultas.index')->with('status', 'Fakultas berhasil ditambahkan.');
    }

    public function show(Fakultas $fakultas): View
    {
        $fakultas->load(['prodi' => fn ($q) => $q->where('NA', 'N')->orderBy('Nama')]);

        return view('fakultas.show', compact('fakultas'));
    }

    public function edit(Fakultas $fakultas): RedirectResponse
    {
        return redirect()->route('fakultas.index');
    }

    public function update(UpdateFakultasRequest $request, Fakultas $fakultas): RedirectResponse
    {
        $fakultas->update($request->validated());

        return redirect()->route('fakultas.index')->with('status', 'Fakultas berhasil diperbarui.');
    }

    public function destroy(Fakultas $fakultas): RedirectResponse
    {
        $fakultas->update(['NA' => 'Y']);

        return redirect()->route('fakultas.index')->with('status', 'Fakultas berhasil dinonaktifkan.');
    }
}
