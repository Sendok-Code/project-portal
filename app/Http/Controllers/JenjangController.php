<?php

namespace App\Http\Controllers;

use App\Http\Requests\Jenjang\StoreJenjangRequest;
use App\Http\Requests\Jenjang\UpdateJenjangRequest;
use App\Models\Jenjang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenjangController extends Controller
{
    public function index(Request $request): View
    {
        $jenjang = Jenjang::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('prodi')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('jenjang.index', compact('jenjang'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jenjang.index');
    }

    public function store(StoreJenjangRequest $request): RedirectResponse
    {
        Jenjang::create($request->validated());

        return redirect()->route('jenjang.index')->with('status', 'Jenjang berhasil ditambahkan.');
    }

    public function edit(Jenjang $jenjang): RedirectResponse
    {
        return redirect()->route('jenjang.index');
    }

    public function update(UpdateJenjangRequest $request, Jenjang $jenjang): RedirectResponse
    {
        $jenjang->update($request->validated());

        return redirect()->route('jenjang.index')->with('status', 'Jenjang berhasil diperbarui.');
    }

    public function destroy(Jenjang $jenjang): RedirectResponse
    {
        $jenjang->update(['NA' => 'Y']);

        return redirect()->route('jenjang.index')->with('status', 'Jenjang berhasil dinonaktifkan.');
    }
}
