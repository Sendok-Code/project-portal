<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisKurikulum\StoreJenisKurikulumRequest;
use App\Http\Requests\JenisKurikulum\UpdateJenisKurikulumRequest;
use App\Models\JenisKurikulum;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JenisKurikulumController extends Controller
{
    public function index(Request $request): View
    {
        $jenisKurikulum = JenisKurikulum::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('jeniskurikulum.index', [
            'jenisKurikulum' => $jenisKurikulum,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jeniskurikulum.index');
    }

    public function store(StoreJenisKurikulumRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $jenisKurikulum = new JenisKurikulum($request->validated());
            $jenisKurikulum->JenisKurikulumID = JenisKurikulum::nextId();
            $jenisKurikulum->save();
        });

        return redirect()->route('jeniskurikulum.index')->with('status', 'Jenis kurikulum berhasil ditambahkan.');
    }

    public function edit(JenisKurikulum $jenisKurikulum): RedirectResponse
    {
        return redirect()->route('jeniskurikulum.index');
    }

    public function update(UpdateJenisKurikulumRequest $request, JenisKurikulum $jenisKurikulum): RedirectResponse
    {
        $jenisKurikulum->update($request->validated());

        return redirect()->route('jeniskurikulum.index')->with('status', 'Jenis kurikulum berhasil diperbarui.');
    }

    public function destroy(JenisKurikulum $jenisKurikulum): RedirectResponse
    {
        $jenisKurikulum->update(['NA' => 'Y']);

        return redirect()->route('jeniskurikulum.index')->with('status', 'Jenis kurikulum berhasil dinonaktifkan.');
    }
}
