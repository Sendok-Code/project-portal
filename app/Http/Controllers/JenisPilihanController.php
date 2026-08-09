<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisPilihan\StoreJenisPilihanRequest;
use App\Http\Requests\JenisPilihan\UpdateJenisPilihanRequest;
use App\Models\JenisPilihan;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JenisPilihanController extends Controller
{
    public function index(Request $request): View
    {
        $jenisPilihan = JenisPilihan::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->orderBy('Urutan')
            ->paginate(25)
            ->withQueryString();

        return view('jenispilihan.index', [
            'jenisPilihan' => $jenisPilihan,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jenispilihan.index');
    }

    public function store(StoreJenisPilihanRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $jenisPilihan = new JenisPilihan($request->validated());
            $jenisPilihan->JenisPilihanID = JenisPilihan::nextId();
            $jenisPilihan->save();
        });

        return redirect()->route('jenispilihan.index')->with('status', 'Jenis pilihan berhasil ditambahkan.');
    }

    public function edit(JenisPilihan $jenisPilihan): RedirectResponse
    {
        return redirect()->route('jenispilihan.index');
    }

    public function update(UpdateJenisPilihanRequest $request, JenisPilihan $jenisPilihan): RedirectResponse
    {
        $jenisPilihan->update($request->validated());

        return redirect()->route('jenispilihan.index')->with('status', 'Jenis pilihan berhasil diperbarui.');
    }

    public function destroy(JenisPilihan $jenisPilihan): RedirectResponse
    {
        $jenisPilihan->update(['NA' => 'Y']);

        return redirect()->route('jenispilihan.index')->with('status', 'Jenis pilihan berhasil dinonaktifkan.');
    }
}
