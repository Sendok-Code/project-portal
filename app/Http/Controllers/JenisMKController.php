<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisMK\StoreJenisMKRequest;
use App\Http\Requests\JenisMK\UpdateJenisMKRequest;
use App\Models\JenisMK;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JenisMKController extends Controller
{
    public function index(Request $request): View
    {
        $jenisMK = JenisMK::query()
            ->where('NA', 'N')
            ->with('prodi')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->orderBy('Urutan')
            ->paginate(25)
            ->withQueryString();

        return view('jenismk.index', [
            'jenisMK' => $jenisMK,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jenismk.index');
    }

    public function store(StoreJenisMKRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $jenisMK = new JenisMK($request->validated());
            $jenisMK->JenisMKID = JenisMK::nextId();
            $jenisMK->save();
        });

        return redirect()->route('jenismk.index')->with('status', 'Jenis MK berhasil ditambahkan.');
    }

    public function edit(JenisMK $jenisMK): RedirectResponse
    {
        return redirect()->route('jenismk.index');
    }

    public function update(UpdateJenisMKRequest $request, JenisMK $jenisMK): RedirectResponse
    {
        $jenisMK->update($request->validated());

        return redirect()->route('jenismk.index')->with('status', 'Jenis MK berhasil diperbarui.');
    }

    public function destroy(JenisMK $jenisMK): RedirectResponse
    {
        $jenisMK->update(['NA' => 'Y']);

        return redirect()->route('jenismk.index')->with('status', 'Jenis MK berhasil dinonaktifkan.');
    }
}
