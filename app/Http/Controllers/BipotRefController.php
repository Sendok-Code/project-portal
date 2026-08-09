<?php

namespace App\Http\Controllers;

use App\Http\Requests\BipotRef\StoreBipotRefRequest;
use App\Http\Requests\BipotRef\UpdateBipotRefRequest;
use App\Models\BipotNama;
use App\Models\BipotRef;
use App\Models\Prodi;
use App\Models\Program;
use App\Models\Rekening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BipotRefController extends Controller
{
    public function index(Request $request): View
    {
        $bipotRef = BipotRef::query()
            ->where('NA', 'N')
            ->with(['bipotNama', 'prodi'])
            ->when($request->filled('Angkatan'), fn ($q) => $q->where('Angkatan', $request->string('Angkatan')))
            ->orderByDesc('Angkatan')
            ->paginate(25)
            ->withQueryString();

        return view('bipotref.index', [
            'bipotRef' => $bipotRef,
            'bipotNama' => BipotNama::where('NA', 'N')->orderBy('Nama')->get(),
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
            'program' => Program::where('NA', 'N')->orderBy('Nama')->get(),
            'rekening' => Rekening::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('bipotref.index');
    }

    public function store(StoreBipotRefRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $bipotRef = new BipotRef($request->validated());
            $bipotRef->BIPOTRefID = BipotRef::nextId();
            $bipotRef->save();
        });

        return redirect()->route('bipotref.index')->with('status', 'Referensi biaya berhasil ditambahkan.');
    }

    public function edit(BipotRef $bipotRef): RedirectResponse
    {
        return redirect()->route('bipotref.index');
    }

    public function update(UpdateBipotRefRequest $request, BipotRef $bipotRef): RedirectResponse
    {
        $bipotRef->update($request->validated());

        return redirect()->route('bipotref.index')->with('status', 'Referensi biaya berhasil diperbarui.');
    }

    public function destroy(BipotRef $bipotRef): RedirectResponse
    {
        $bipotRef->update(['NA' => 'Y']);

        return redirect()->route('bipotref.index')->with('status', 'Referensi biaya berhasil dinonaktifkan.');
    }
}
