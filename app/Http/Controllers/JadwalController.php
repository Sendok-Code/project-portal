<?php

namespace App\Http\Controllers;

use App\Http\Requests\Jadwal\StoreJadwalRequest;
use App\Http\Requests\Jadwal\UpdateJadwalRequest;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $jadwal = Jadwal::query()
            ->with(['mataKuliah', 'dosen', 'prodi'])
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('DosenID'), fn ($q) => $q->where('DosenID', $request->string('DosenID')))
            ->orderBy('TahunID', 'desc')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('jadwal.index', [
            'jadwal' => $jadwal,
            'tahun' => Tahun::orderByDesc('TahunID')->get(),
            'prodi' => Prodi::orderBy('Nama')->get(),
            'mataKuliah' => MataKuliah::where('NA', 'N')->orderBy('Nama')->get(),
            'dosen' => Dosen::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jadwal.index');
    }

    public function store(StoreJadwalRequest $request): RedirectResponse
    {
        $jadwal = DB::transaction(function () use ($request) {
            $mataKuliah = MataKuliah::findOrFail($request->integer('MKID'));

            $jadwal = new Jadwal($request->validated());
            $jadwal->JadwalID = Jadwal::nextId();
            $jadwal->MKKode = $mataKuliah->MKKode;
            $jadwal->Nama = $mataKuliah->Nama;
            $jadwal->SKSAsli = $mataKuliah->SKS;
            $jadwal->NoSurat = '';
            $jadwal->TglSurat = now();
            $jadwal->save();

            return $jadwal;
        });

        return redirect()->route('jadwal.show', $jadwal)->with('status', 'Jadwal kelas berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal): View
    {
        $jadwal->load(['mataKuliah', 'dosen', 'prodi', 'krs.mahasiswa']);

        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal): RedirectResponse
    {
        return redirect()->route('jadwal.index');
    }

    public function update(UpdateJadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return redirect()->route('jadwal.show', $jadwal)->with('status', 'Jadwal kelas berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update(['NA' => 'Y']);

        return redirect()->route('jadwal.index')->with('status', 'Jadwal kelas berhasil dinonaktifkan.');
    }
}
