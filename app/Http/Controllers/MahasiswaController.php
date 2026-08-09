<?php

namespace App\Http\Controllers;

use App\Http\Requests\Mahasiswa\StoreMahasiswaRequest;
use App\Http\Requests\Mahasiswa\UpdateMahasiswaRequest;
use App\Models\Agama;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\Program;
use App\Models\StatusAwal;
use App\Models\StatusMhsw;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = Mhsw::query()
            ->with(['prodi', 'program', 'statusMhsw'])
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('StatusMhswID'), fn ($q) => $q->where('StatusMhswID', $request->string('StatusMhswID')))
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('Nama', 'like', $term)->orWhere('MhswID', 'like', $term));
            })
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('mahasiswa.index', [
            'mahasiswa' => $mahasiswa,
            'prodi' => Prodi::orderBy('Nama')->get(),
            'program' => Program::orderBy('Nama')->get(),
            'statusMhsw' => StatusMhsw::orderBy('Nama')->get(),
            'statusAwal' => StatusAwal::orderBy('Nama')->get(),
            'agama' => Agama::orderBy('Nama')->get(),
            'dosenPa' => Dosen::orderBy('Nama')->get(),
            'kelas' => Kelas::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('mahasiswa.index');
    }

    public function store(StoreMahasiswaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $plainPassword = $validated['password'];
        unset($validated['password']);

        $mhsw = new Mhsw($validated);
        $mhsw->MhswID = $validated['MhswID'];
        $mhsw->Login = $validated['Login'];
        $mhsw->Password = $plainPassword; // hashed via setPasswordAttribute mutator
        $mhsw->KDPIN = (string) random_int(100000, 999999);
        $mhsw->LoginBuat = $request->user('mhsw')?->Login ?? 'system';
        $mhsw->save();

        return redirect()->route('mahasiswa.show', $mhsw)->with('status', 'Mahasiswa berhasil ditambahkan.');
    }

    public function show(Mhsw $mhsw): View
    {
        $mhsw->load(['prodi.fakultas', 'program', 'statusMhsw', 'statusAwal', 'agama', 'konsentrasi', 'kelas']);

        return view('mahasiswa.show', compact('mhsw'));
    }

    public function edit(Mhsw $mhsw): RedirectResponse
    {
        return redirect()->route('mahasiswa.index');
    }

    public function update(UpdateMahasiswaRequest $request, Mhsw $mhsw): RedirectResponse
    {
        $mhsw->fill($request->validated());
        $mhsw->LoginEdit = $request->user('mhsw')?->Login ?? 'system';
        $mhsw->save();

        return redirect()->route('mahasiswa.show', $mhsw)->with('status', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mhsw $mhsw): RedirectResponse
    {
        $mhsw->delete();

        return redirect()->route('mahasiswa.index')->with('status', 'Data mahasiswa berhasil dihapus.');
    }
}
