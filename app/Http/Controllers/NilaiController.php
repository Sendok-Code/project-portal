<?php

namespace App\Http\Controllers;

use App\Http\Requests\Nilai\StoreNilaiRequest;
use App\Http\Requests\Nilai\UpdateNilaiRequest;
use App\Models\Nilai;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $nilai = Nilai::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->orderByDesc('Bobot')
            ->paginate(25)
            ->withQueryString();

        return view('nilai.index', [
            'nilai' => $nilai,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('nilai.index');
    }

    public function store(StoreNilaiRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $nilai = new Nilai($request->validated());
            $nilai->NilaiID = Nilai::nextId();
            $nilai->save();
        });

        return redirect()->route('nilai.index')->with('status', 'Skala nilai berhasil ditambahkan.');
    }

    public function edit(Nilai $nilai): RedirectResponse
    {
        return redirect()->route('nilai.index');
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai): RedirectResponse
    {
        $nilai->update($request->validated());

        return redirect()->route('nilai.index')->with('status', 'Skala nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai): RedirectResponse
    {
        $nilai->update(['NA' => 'Y']);

        return redirect()->route('nilai.index')->with('status', 'Skala nilai berhasil dinonaktifkan.');
    }
}
