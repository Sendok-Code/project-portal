<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ruang\StoreRuangRequest;
use App\Http\Requests\Ruang\UpdateRuangRequest;
use App\Models\Kampus;
use App\Models\Prodi;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RuangController extends Controller
{
    public function index(Request $request): View
    {
        $ruang = Ruang::query()
            ->where('NA', 'N')
            ->with('kampus')
            ->when($request->filled('KampusID'), fn ($q) => $q->where('KampusID', $request->string('KampusID')))
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->orderBy('RuangID')
            ->paginate(25)
            ->withQueryString();

        return view('ruang.index', [
            'ruang' => $ruang,
            'kampus' => Kampus::where('NA', 'N')->orderBy('Nama')->get(),
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('ruang.index');
    }

    public function store(StoreRuangRequest $request): RedirectResponse
    {
        Ruang::create($request->validated());

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil ditambahkan.');
    }

    public function edit(Ruang $ruang): RedirectResponse
    {
        return redirect()->route('ruang.index');
    }

    public function update(UpdateRuangRequest $request, Ruang $ruang): RedirectResponse
    {
        $ruang->update($request->validated());

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil diperbarui.');
    }

    public function destroy(Ruang $ruang): RedirectResponse
    {
        $ruang->update(['NA' => 'Y']);

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil dinonaktifkan.');
    }
}
