<?php

namespace App\Http\Controllers;

use App\Http\Requests\Alumni\StoreAlumniKerjaRequest;
use App\Http\Requests\Alumni\UpdateAlumniRequest;
use App\Models\Alumni;
use App\Models\AlumniKerja;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * BAA-side alumni roster: browse/search graduates and edit their profile +
 * employment history. Mirrors legacy `baa/alumni.php` + `alumni.edt.php` +
 * `alumni.edt.pekerjaan.php` (admin mode).
 */
class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $alumni = Alumni::query()
            ->where('NA', 'N')
            ->whereHas('mahasiswa', function ($q) use ($request) {
                $q->when($request->filled('ProdiID'), fn ($sub) => $sub->where('ProdiID', $request->string('ProdiID')));
                $q->when($request->filled('q'), function ($sub) use ($request) {
                    $term = '%'.$request->string('q').'%';
                    $sub->where(fn ($s) => $s->where('MhswID', 'like', $term)->orWhere('Nama', 'like', $term));
                });
            })
            ->with('mahasiswa.prodi')
            ->orderByDesc('TanggalBuat')
            ->paginate(25)
            ->withQueryString();

        return view('alumni.index', [
            'alumni' => $alumni,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function edit(Alumni $alumni): View
    {
        $alumni->load(['mahasiswa.prodi', 'pekerjaan']);

        return view('alumni.edit', compact('alumni'));
    }

    public function update(UpdateAlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $alumni->update($request->validated());

        return back()->with('status', 'Profil alumni berhasil diperbarui.');
    }

    public function storeKerja(StoreAlumniKerjaRequest $request, Alumni $alumni): RedirectResponse
    {
        $kerja = new AlumniKerja($request->validated());
        $kerja->AlumniKerjaID = AlumniKerja::nextId();
        $kerja->MhswID = $alumni->MhswID;
        $kerja->save();

        return back()->with('status', 'Riwayat pekerjaan berhasil ditambahkan.');
    }

    public function destroyKerja(AlumniKerja $alumniKerja): RedirectResponse
    {
        $alumniKerja->update(['NA' => 'Y']);

        return back()->with('status', 'Riwayat pekerjaan berhasil dihapus.');
    }
}
