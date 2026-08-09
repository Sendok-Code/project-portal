<?php

namespace App\Http\Controllers;

use App\Http\Requests\HariLibur\StoreHariLiburRequest;
use App\Http\Requests\HariLibur\UpdateHariLiburRequest;
use App\Models\HariLibur;
use App\Models\JenisLibur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HariLiburController extends Controller
{
    public function index(Request $request): View
    {
        $hariLibur = HariLibur::query()
            ->where('NA', 'N')
            ->with('jenisLibur')
            ->when($request->filled('JenisLiburID'), fn ($q) => $q->where('JenisLiburID', $request->string('JenisLiburID')))
            ->orderByDesc('Tanggal')
            ->paginate(25)
            ->withQueryString();

        return view('harilibur.index', [
            'hariLibur' => $hariLibur,
            'jenisLibur' => JenisLibur::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('harilibur.index');
    }

    public function store(StoreHariLiburRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $hariLibur = new HariLibur($request->validated());
            $hariLibur->HariLiburID = HariLibur::nextId();
            $hariLibur->save();
        });

        return redirect()->route('harilibur.index')->with('status', 'Hari libur berhasil ditambahkan.');
    }

    public function edit(HariLibur $hariLibur): RedirectResponse
    {
        return redirect()->route('harilibur.index');
    }

    public function update(UpdateHariLiburRequest $request, HariLibur $hariLibur): RedirectResponse
    {
        $hariLibur->update($request->validated());

        return redirect()->route('harilibur.index')->with('status', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(HariLibur $hariLibur): RedirectResponse
    {
        $hariLibur->update(['NA' => 'Y']);

        return redirect()->route('harilibur.index')->with('status', 'Hari libur berhasil dinonaktifkan.');
    }
}
