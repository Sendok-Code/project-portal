<?php

namespace App\Http\Controllers;

use App\Http\Requests\Kampus\StoreKampusRequest;
use App\Http\Requests\Kampus\UpdateKampusRequest;
use App\Models\Kampus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KampusController extends Controller
{
    public function index(Request $request): View
    {
        $kampus = Kampus::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('ruang')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('kampus.index', compact('kampus'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('kampus.index');
    }

    public function store(StoreKampusRequest $request): RedirectResponse
    {
        Kampus::create($request->validated());

        return redirect()->route('kampus.index')->with('status', 'Kampus berhasil ditambahkan.');
    }

    public function edit(Kampus $kampus): RedirectResponse
    {
        return redirect()->route('kampus.index');
    }

    public function update(UpdateKampusRequest $request, Kampus $kampus): RedirectResponse
    {
        $kampus->update($request->validated());

        return redirect()->route('kampus.index')->with('status', 'Kampus berhasil diperbarui.');
    }

    public function destroy(Kampus $kampus): RedirectResponse
    {
        $kampus->update(['NA' => 'Y']);

        return redirect()->route('kampus.index')->with('status', 'Kampus berhasil dinonaktifkan.');
    }
}
