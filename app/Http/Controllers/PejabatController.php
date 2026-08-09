<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pejabat\StorePejabatRequest;
use App\Http\Requests\Pejabat\UpdatePejabatRequest;
use App\Models\Fakultas;
use App\Models\Pejabat;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PejabatController extends Controller
{
    public function index(Request $request): View
    {
        $pejabat = Pejabat::query()
            ->where('NA', 'N')
            ->with(['fakultas', 'prodi'])
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->orderBy('Urutan')
            ->paginate(25)
            ->withQueryString();

        return view('pejabat.index', [
            'pejabat' => $pejabat,
            'fakultas' => Fakultas::where('NA', 'N')->orderBy('Nama')->get(),
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('pejabat.index');
    }

    public function store(StorePejabatRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $pejabat = new Pejabat($request->validated());
            $pejabat->PejabatID = Pejabat::nextId();
            $pejabat->save();
        });

        return redirect()->route('pejabat.index')->with('status', 'Pejabat berhasil ditambahkan.');
    }

    public function edit(Pejabat $pejabat): RedirectResponse
    {
        return redirect()->route('pejabat.index');
    }

    public function update(UpdatePejabatRequest $request, Pejabat $pejabat): RedirectResponse
    {
        $pejabat->update($request->validated());

        return redirect()->route('pejabat.index')->with('status', 'Pejabat berhasil diperbarui.');
    }

    public function destroy(Pejabat $pejabat): RedirectResponse
    {
        $pejabat->update(['NA' => 'Y']);

        return redirect()->route('pejabat.index')->with('status', 'Pejabat berhasil dinonaktifkan.');
    }
}
