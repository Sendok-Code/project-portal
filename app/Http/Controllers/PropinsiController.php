<?php

namespace App\Http\Controllers;

use App\Http\Requests\Propinsi\StorePropinsiRequest;
use App\Http\Requests\Propinsi\UpdatePropinsiRequest;
use App\Models\Propinsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Master data for the Propinsi → Kabupaten/Kota cascading select used by
 * the mhsw biodata form. The underlying `propinsi` table is a single flat
 * table — one row per (province, kabupaten/kota) pair — so "add a new
 * province" and "add another kabupaten/kota to an existing province" are
 * the same action here: create a row, reusing an existing PropinsiID or a
 * new one. Lets staff correct/extend this data as provinces split
 * (pemekaran) or a gap is noticed, without needing a DB migration.
 */
class PropinsiController extends Controller
{
    public function index(Request $request): View
    {
        $propinsi = Propinsi::query()
            ->where('NA', 'N')
            ->when($request->filled('PropinsiID'), fn ($q) => $q->where('PropinsiID', $request->string('PropinsiID')))
            ->orderBy('NamaPropinsi')
            ->orderBy('NamaDaerah')
            ->paginate(25)
            ->withQueryString();

        return view('propinsi.index', [
            'propinsi' => $propinsi,
            'propinsiOptions' => Propinsi::where('NA', 'N')->select('PropinsiID', 'NamaPropinsi')->distinct()->orderBy('NamaPropinsi')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('propinsi.index');
    }

    public function store(StorePropinsiRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $nextSeq = Propinsi::where('PropinsiID', $validated['PropinsiID'])->count() + 1;

        Propinsi::create([
            'PropinsiID' => $validated['PropinsiID'],
            'NamaPropinsi' => $validated['NamaPropinsi'],
            'DaerahID' => $validated['PropinsiID'].str_pad((string) $nextSeq, 2, '0', STR_PAD_LEFT),
            'NamaDaerah' => $validated['NamaDaerah'],
            'NA' => 'N',
        ]);

        return redirect()->route('propinsi.index')->with('status', 'Kabupaten/Kota berhasil ditambahkan.');
    }

    public function edit(Propinsi $propinsi): RedirectResponse
    {
        return redirect()->route('propinsi.index');
    }

    /**
     * Renaming the province (NamaPropinsi) applies to every kabupaten/kota
     * row under the same PropinsiID, so the name stays consistent across
     * the whole group — only NamaDaerah is specific to this one row.
     */
    public function update(UpdatePropinsiRequest $request, Propinsi $propinsi): RedirectResponse
    {
        $validated = $request->validated();

        Propinsi::where('PropinsiID', $propinsi->PropinsiID)->update(['NamaPropinsi' => $validated['NamaPropinsi']]);
        $propinsi->update(['NamaDaerah' => $validated['NamaDaerah']]);

        return redirect()->route('propinsi.index')->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Propinsi $propinsi): RedirectResponse
    {
        $propinsi->update(['NA' => 'Y']);

        return redirect()->route('propinsi.index')->with('status', 'Kabupaten/Kota berhasil dinonaktifkan.');
    }
}
