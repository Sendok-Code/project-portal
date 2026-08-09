<?php

namespace App\Http\Controllers;

use App\Http\Requests\KknNagari\StoreKknNagariRequest;
use App\Http\Requests\KknNagari\UpdateKknNagariRequest;
use App\Models\Dosen;
use App\Models\KknNagari;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KknNagariController extends Controller
{
    /**
     * Admin-managed KKN placement locations — students self-register
     * into these via the separate student-facing KknController.
     */
    public function index(Request $request): View
    {
        $kknNagari = KknNagari::query()
            ->where('NA', '<>', 'Y')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->with('dosen')
            ->withCount('peserta')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('kknnagari.index', [
            'kknNagari' => $kknNagari,
            'dosen' => Dosen::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('kknnagari.index');
    }

    public function store(StoreKknNagariRequest $request): RedirectResponse
    {
        $kknNagari = DB::transaction(function () use ($request) {
            $kknNagari = new KknNagari($request->validated());
            $kknNagari->NagariID = KknNagari::nextId();
            $kknNagari->NA = 'N';
            $kknNagari->save();

            return $kknNagari;
        });

        return redirect()->route('kknnagari.show', $kknNagari)->with('status', 'Lokasi KKN berhasil ditambahkan.');
    }

    public function show(KknNagari $kknNagari): View
    {
        $kknNagari->load(['dosen', 'peserta.mahasiswa']);

        return view('kknnagari.show', compact('kknNagari'));
    }

    public function edit(KknNagari $kknNagari): RedirectResponse
    {
        return redirect()->route('kknnagari.index');
    }

    public function update(UpdateKknNagariRequest $request, KknNagari $kknNagari): RedirectResponse
    {
        $kknNagari->update($request->validated());

        return redirect()->route('kknnagari.show', $kknNagari)->with('status', 'Lokasi KKN berhasil diperbarui.');
    }

    public function destroy(KknNagari $kknNagari): RedirectResponse
    {
        $kknNagari->update(['NA' => 'Y']);

        return redirect()->route('kknnagari.index')->with('status', 'Lokasi KKN berhasil dinonaktifkan.');
    }
}
