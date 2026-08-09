<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisPresensi\SaveJenisPresensiRequest;
use App\Models\JenisPresensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Master data for attendance status codes (Hadir/Sakit/Izin/Alpa/...) used
 * by DosenPresensiController. Seeded with 4 sensible defaults this session
 * (legacy has no real data for this table) — this page lets staff correct
 * or extend that list without a code change.
 */
class JenisPresensiController extends Controller
{
    public function index(): View
    {
        return view('jenispresensi.index', [
            'jenisPresensi' => JenisPresensi::where('NA', 'N')->orderByDesc('Nilai')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jenispresensi.index');
    }

    public function store(SaveJenisPresensiRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['Def'] === 'Y') {
            JenisPresensi::where('Def', 'Y')->update(['Def' => 'N']);
        }

        JenisPresensi::create($validated + ['NA' => 'N']);

        return redirect()->route('jenispresensi.index')->with('status', 'Jenis presensi berhasil ditambahkan.');
    }

    public function edit(JenisPresensi $jenisPresensi): RedirectResponse
    {
        return redirect()->route('jenispresensi.index');
    }

    public function update(SaveJenisPresensiRequest $request, JenisPresensi $jenisPresensi): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['Def'] === 'Y') {
            JenisPresensi::where('Def', 'Y')->where('JenisPresensiID', '!=', $jenisPresensi->JenisPresensiID)->update(['Def' => 'N']);
        }

        $jenisPresensi->update($validated);

        return redirect()->route('jenispresensi.index')->with('status', 'Jenis presensi berhasil diperbarui.');
    }

    public function destroy(JenisPresensi $jenisPresensi): RedirectResponse
    {
        abort_if($jenisPresensi->Def === 'Y', 422, 'Tidak bisa menonaktifkan status default. Jadikan status lain sebagai default terlebih dahulu.');

        $jenisPresensi->update(['NA' => 'Y']);

        return redirect()->route('jenispresensi.index')->with('status', 'Jenis presensi berhasil dinonaktifkan.');
    }
}
