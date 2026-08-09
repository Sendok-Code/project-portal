<?php

namespace App\Http\Controllers;

use App\Http\Requests\Keskul\SaveXkulButirRequest;
use App\Http\Requests\Keskul\SaveXkulSubSubUnsurRequest;
use App\Http\Requests\Keskul\SaveXkulSubUnsurRequest;
use App\Http\Requests\Keskul\SaveXkulUnsurRequest;
use App\Models\XkulButir;
use App\Models\XkulSubSubUnsur;
use App\Models\XkulSubUnsur;
use App\Models\XkulUnsur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Admin management of the 4-level Keskul catalog (Unsur → SubUnsur →
 * SubSubUnsur → Butir) — a drill-down series of simple CRUD lists. The
 * Butir (leaf) level carries the point value a student's activity
 * submission automatically receives. Mirrors legacy `keskul/` catalog
 * admin (reached ad-hoc from the cascading AJAX dropdowns in the original
 * app; there was no dedicated catalog-management screen there, so this
 * page is new but manages the same tables).
 */
class KeskulKatalogController extends Controller
{
    public function unsur(): View
    {
        return view('keskul-katalog.unsur', [
            'unsur' => XkulUnsur::where('NA', 'N')->withCount('subUnsur')->orderBy('Nama')->get(),
        ]);
    }

    public function storeUnsur(SaveXkulUnsurRequest $request): RedirectResponse
    {
        XkulUnsur::create($request->validated());

        return redirect()->route('keskul-katalog.unsur')->with('status', 'Unsur berhasil ditambahkan.');
    }

    public function updateUnsur(SaveXkulUnsurRequest $request, XkulUnsur $unsur): RedirectResponse
    {
        $unsur->update($request->validated());

        return redirect()->route('keskul-katalog.unsur')->with('status', 'Unsur berhasil diperbarui.');
    }

    public function destroyUnsur(XkulUnsur $unsur): RedirectResponse
    {
        $unsur->update(['NA' => 'Y']);

        return redirect()->route('keskul-katalog.unsur')->with('status', 'Unsur berhasil dinonaktifkan.');
    }

    public function subUnsur(XkulUnsur $unsur): View
    {
        return view('keskul-katalog.subunsur', [
            'unsur' => $unsur,
            'subUnsur' => $unsur->subUnsur()->where('NA', 0)->withCount('subSubUnsur')->orderBy('Nama')->get(),
        ]);
    }

    public function storeSubUnsur(SaveXkulSubUnsurRequest $request, XkulUnsur $unsur): RedirectResponse
    {
        $item = new XkulSubUnsur($request->validated());
        $item->UnsurID = $unsur->UnsurID;
        $item->save();

        return redirect()->route('keskul-katalog.subunsur', $unsur)->with('status', 'Sub-Unsur berhasil ditambahkan.');
    }

    public function updateSubUnsur(SaveXkulSubUnsurRequest $request, XkulSubUnsur $subUnsur): RedirectResponse
    {
        $subUnsur->update($request->validated());

        return redirect()->route('keskul-katalog.subunsur', $subUnsur->UnsurID)->with('status', 'Sub-Unsur berhasil diperbarui.');
    }

    public function destroySubUnsur(XkulSubUnsur $subUnsur): RedirectResponse
    {
        $unsurId = $subUnsur->UnsurID;
        $subUnsur->update(['NA' => 1]);

        return redirect()->route('keskul-katalog.subunsur', $unsurId)->with('status', 'Sub-Unsur berhasil dinonaktifkan.');
    }

    public function subSubUnsur(XkulSubUnsur $subUnsur): View
    {
        return view('keskul-katalog.subsubunsur', [
            'subUnsur' => $subUnsur,
            'subSubUnsur' => $subUnsur->subSubUnsur()->where('NA', 0)->withCount('butir')->orderBy('Nama')->get(),
        ]);
    }

    public function storeSubSubUnsur(SaveXkulSubSubUnsurRequest $request, XkulSubUnsur $subUnsur): RedirectResponse
    {
        $item = new XkulSubSubUnsur($request->validated());
        $item->SubUnsurID = $subUnsur->SubUnsurID;
        $item->save();

        return redirect()->route('keskul-katalog.subsubunsur', $subUnsur)->with('status', 'Sub-Sub-Unsur berhasil ditambahkan.');
    }

    public function updateSubSubUnsur(SaveXkulSubSubUnsurRequest $request, XkulSubSubUnsur $subSubUnsur): RedirectResponse
    {
        $subSubUnsur->update($request->validated());

        return redirect()->route('keskul-katalog.subsubunsur', $subSubUnsur->SubUnsurID)->with('status', 'Sub-Sub-Unsur berhasil diperbarui.');
    }

    public function destroySubSubUnsur(XkulSubSubUnsur $subSubUnsur): RedirectResponse
    {
        $subUnsurId = $subSubUnsur->SubUnsurID;
        $subSubUnsur->update(['NA' => 1]);

        return redirect()->route('keskul-katalog.subsubunsur', $subUnsurId)->with('status', 'Sub-Sub-Unsur berhasil dinonaktifkan.');
    }

    public function butir(XkulSubSubUnsur $subSubUnsur): View
    {
        return view('keskul-katalog.butir', [
            'subSubUnsur' => $subSubUnsur,
            'butir' => $subSubUnsur->butir()->where('NA', 0)->orderBy('Nama')->get(),
        ]);
    }

    public function storeButir(SaveXkulButirRequest $request, XkulSubSubUnsur $subSubUnsur): RedirectResponse
    {
        $item = new XkulButir($request->validated());
        $item->SubSubUnsurID = $subSubUnsur->SubSubUnsurID;
        $item->save();

        return redirect()->route('keskul-katalog.butir', $subSubUnsur)->with('status', 'Butir berhasil ditambahkan.');
    }

    public function updateButir(SaveXkulButirRequest $request, XkulButir $butir): RedirectResponse
    {
        $butir->update($request->validated());

        return redirect()->route('keskul-katalog.butir', $butir->SubSubUnsurID)->with('status', 'Butir berhasil diperbarui.');
    }

    public function destroyButir(XkulButir $butir): RedirectResponse
    {
        $subSubUnsurId = $butir->SubSubUnsurID;
        $butir->update(['NA' => 1]);

        return redirect()->route('keskul-katalog.butir', $subSubUnsurId)->with('status', 'Butir berhasil dinonaktifkan.');
    }
}
