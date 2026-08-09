<?php

namespace App\Http\Controllers;

use App\Http\Requests\WisudaPrasyarat\StoreWisudaPrasyaratRequest;
use App\Http\Requests\WisudaPrasyarat\UpdateWisudaPrasyaratRequest;
use App\Models\WisudaPrasyarat;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Master data for the graduation clearance checklist. Mirrors legacy
 * `baa/wisuda.php` "Prasyarat" tab.
 */
class WisudaPrasyaratController extends Controller
{
    public function index(): View
    {
        $prasyarat = WisudaPrasyarat::where('NA', 'N')->orderBy('Nama')->get();

        return view('wisuda-prasyarat.index', compact('prasyarat'));
    }

    public function store(StoreWisudaPrasyaratRequest $request): RedirectResponse
    {
        $item = new WisudaPrasyarat($request->validated());
        $item->save();

        return redirect()->route('wisuda-prasyarat.index')->with('status', 'Prasyarat wisuda berhasil ditambahkan.');
    }

    public function update(UpdateWisudaPrasyaratRequest $request, WisudaPrasyarat $wisudaPrasyarat): RedirectResponse
    {
        $wisudaPrasyarat->update($request->validated());

        return redirect()->route('wisuda-prasyarat.index')->with('status', 'Prasyarat wisuda berhasil diperbarui.');
    }

    public function destroy(WisudaPrasyarat $wisudaPrasyarat): RedirectResponse
    {
        $wisudaPrasyarat->update(['NA' => 'Y']);

        return redirect()->route('wisuda-prasyarat.index')->with('status', 'Prasyarat wisuda berhasil dinonaktifkan.');
    }
}
