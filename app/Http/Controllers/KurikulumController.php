<?php

namespace App\Http\Controllers;

use App\Http\Requests\Kurikulum\StoreKurikulumRequest;
use App\Http\Requests\Kurikulum\UpdateKurikulumRequest;
use App\Models\Kurikulum;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KurikulumController extends Controller
{
    public function index(Request $request): View
    {
        $kurikulum = Kurikulum::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('mataKuliah')
            ->orderByDesc('KurikulumID')
            ->paginate(25)
            ->withQueryString();

        return view('kurikulum.index', [
            'kurikulum' => $kurikulum,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('kurikulum.index');
    }

    public function store(StoreKurikulumRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $kurikulum = new Kurikulum($request->validated());
            $kurikulum->KurikulumID = Kurikulum::nextId();
            $kurikulum->save();
        });

        return redirect()->route('kurikulum.index')->with('status', 'Kurikulum berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum): RedirectResponse
    {
        return redirect()->route('kurikulum.index');
    }

    public function update(UpdateKurikulumRequest $request, Kurikulum $kurikulum): RedirectResponse
    {
        $kurikulum->update($request->validated());

        return redirect()->route('kurikulum.index')->with('status', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum): RedirectResponse
    {
        $kurikulum->update(['NA' => 'Y']);

        return redirect()->route('kurikulum.index')->with('status', 'Kurikulum berhasil dinonaktifkan.');
    }
}
