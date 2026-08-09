<?php

namespace App\Http\Controllers;

use App\Http\Requests\Matrikulasi\SaveMatrikulasiRequest;
use App\Http\Requests\Matrikulasi\StorePesertaRequest;
use App\Models\Matrikulasi;
use App\Models\Mhsw;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Bridging-course batch administration. Legacy's `mhsw` table tracks
 * matrikulasi participation directly on the student row (MatriID/
 * MatriHadir/MatriNilai) rather than through a Jadwal/Krs-shaped
 * enrollment, so peserta management here is a direct Mhsw field update,
 * not a Krs insert — see the Matrikulasi model's docblock for why.
 */
class MatrikulasiController extends Controller
{
    public function index(Request $request): View
    {
        $matrikulasi = Matrikulasi::where('NA', 'N')
            ->withCount('peserta')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->orderByDesc('TahunID')
            ->orderBy('Nama')
            ->get();

        return view('matrikulasi.index', ['matrikulasi' => $matrikulasi]);
    }

    public function store(SaveMatrikulasiRequest $request): RedirectResponse
    {
        $matri = new Matrikulasi($request->validated());
        $matri->MatriID = Matrikulasi::nextId();
        $matri->KapasitasSekarang = 0;
        $matri->NA = 'N';
        $matri->save();

        return redirect()->route('matrikulasi.index')->with('status', 'Batch matrikulasi berhasil ditambahkan.');
    }

    public function update(SaveMatrikulasiRequest $request, Matrikulasi $matrikulasi): RedirectResponse
    {
        $matrikulasi->update($request->validated());

        return redirect()->route('matrikulasi.index')->with('status', 'Batch matrikulasi berhasil diperbarui.');
    }

    public function destroy(Matrikulasi $matrikulasi): RedirectResponse
    {
        abort_if($matrikulasi->KapasitasSekarang > 0, 422, 'Tidak bisa menonaktifkan batch yang masih memiliki peserta.');

        $matrikulasi->update(['NA' => 'Y']);

        return redirect()->route('matrikulasi.index')->with('status', 'Batch matrikulasi berhasil dinonaktifkan.');
    }

    public function show(Request $request, Matrikulasi $matrikulasi): View
    {
        $matrikulasi->load(['peserta' => fn ($q) => $q->orderBy('Nama')]);

        $hasil = collect();
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $hasil = Mhsw::where('MatriID', 0)
                ->where(fn ($q) => $q->where('Nama', 'like', $term)->orWhere('MhswID', 'like', $term))
                ->orderBy('Nama')
                ->limit(20)
                ->get();
        }

        return view('matrikulasi.show', [
            'matrikulasi' => $matrikulasi,
            'hasil' => $hasil,
            'q' => $request->string('q')->toString(),
        ]);
    }

    public function storePeserta(StorePesertaRequest $request, Matrikulasi $matrikulasi): RedirectResponse
    {
        abort_if($matrikulasi->KapasitasSekarang >= $matrikulasi->KapasitasMaksimum, 422, 'Kapasitas batch matrikulasi ini sudah penuh.');

        $mhsw = Mhsw::findOrFail($request->string('MhswID')->toString());
        abort_if($mhsw->MatriID != 0, 422, 'Mahasiswa ini sudah terdaftar di batch matrikulasi lain.');

        DB::transaction(function () use ($mhsw, $matrikulasi) {
            $mhsw->MatriID = $matrikulasi->MatriID;
            $mhsw->MatriHadir = 'N';
            $mhsw->MatriNilai = null;
            $mhsw->save();

            $matrikulasi->increment('KapasitasSekarang');
        });

        return back()->with('status', 'Peserta berhasil ditambahkan.');
    }

    public function destroyPeserta(Mhsw $mhsw): RedirectResponse
    {
        $matrikulasi = Matrikulasi::findOrFail($mhsw->MatriID);

        DB::transaction(function () use ($mhsw, $matrikulasi) {
            $mhsw->MatriID = 0;
            $mhsw->MatriHadir = 'N';
            $mhsw->MatriNilai = null;
            $mhsw->save();

            if ($matrikulasi->KapasitasSekarang > 0) {
                $matrikulasi->decrement('KapasitasSekarang');
            }
        });

        return back()->with('status', 'Peserta berhasil dikeluarkan dari batch.');
    }

    public function updateHadir(Request $request, Mhsw $mhsw): RedirectResponse
    {
        $request->validate(['MatriHadir' => ['required', 'in:Y,N']]);

        $mhsw->MatriHadir = $request->string('MatriHadir')->toString();
        $mhsw->save();

        return back()->with('status', 'Kehadiran matrikulasi berhasil diperbarui.');
    }

    public function updateNilai(Request $request, Mhsw $mhsw): RedirectResponse
    {
        $request->validate(['MatriNilai' => ['nullable', 'string', 'max:10']]);

        $mhsw->MatriNilai = $request->string('MatriNilai')->toString() ?: null;
        $mhsw->save();

        return back()->with('status', 'Nilai matrikulasi berhasil diperbarui.');
    }
}
