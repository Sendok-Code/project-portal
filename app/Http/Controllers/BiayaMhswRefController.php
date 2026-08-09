<?php

namespace App\Http\Controllers;

use App\Http\Requests\BiayaMhswRef\StoreBiayaMhswRefRequest;
use App\Http\Requests\BiayaMhswRef\UpdateBiayaMhswRefRequest;
use App\Models\BiayaMhswRef;
use App\Models\Jenjang;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BiayaMhswRefController extends Controller
{
    public function index(Request $request): View
    {
        $biayaMhswRef = BiayaMhswRef::query()
            ->where('NA', 'N')
            ->with(['jenjang', 'program'])
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->orderByDesc('TahunID')
            ->paginate(25)
            ->withQueryString();

        return view('biayamhswref.index', [
            'biayaMhswRef' => $biayaMhswRef,
            'jenjang' => Jenjang::where('NA', 'N')->orderBy('Nama')->get(),
            'program' => Program::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('biayamhswref.index');
    }

    public function store(StoreBiayaMhswRefRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $biayaMhswRef = new BiayaMhswRef($request->validated());
            $biayaMhswRef->RefID = BiayaMhswRef::nextId();
            $biayaMhswRef->save();
        });

        return redirect()->route('biayamhswref.index')->with('status', 'Referensi biaya berhasil ditambahkan.');
    }

    public function edit(BiayaMhswRef $biayaMhswRef): RedirectResponse
    {
        return redirect()->route('biayamhswref.index');
    }

    public function update(UpdateBiayaMhswRefRequest $request, BiayaMhswRef $biayaMhswRef): RedirectResponse
    {
        $biayaMhswRef->update($request->validated());

        return redirect()->route('biayamhswref.index')->with('status', 'Referensi biaya berhasil diperbarui.');
    }

    public function destroy(BiayaMhswRef $biayaMhswRef): RedirectResponse
    {
        $biayaMhswRef->update(['NA' => 'Y']);

        return redirect()->route('biayamhswref.index')->with('status', 'Referensi biaya berhasil dinonaktifkan.');
    }
}
