<?php

namespace App\Http\Controllers;

use App\Http\Requests\Rekening\StoreRekeningRequest;
use App\Http\Requests\Rekening\UpdateRekeningRequest;
use App\Models\Rekening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekeningController extends Controller
{
    public function index(Request $request): View
    {
        $rekening = Rekening::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('rekening.index', compact('rekening'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('rekening.index');
    }

    public function store(StoreRekeningRequest $request): RedirectResponse
    {
        Rekening::create($request->validated());

        return redirect()->route('rekening.index')->with('status', 'Rekening berhasil ditambahkan.');
    }

    public function edit(Rekening $rekening): RedirectResponse
    {
        return redirect()->route('rekening.index');
    }

    public function update(UpdateRekeningRequest $request, Rekening $rekening): RedirectResponse
    {
        $rekening->update($request->validated());

        return redirect()->route('rekening.index')->with('status', 'Rekening berhasil diperbarui.');
    }

    public function destroy(Rekening $rekening): RedirectResponse
    {
        $rekening->update(['NA' => 'Y']);

        return redirect()->route('rekening.index')->with('status', 'Rekening berhasil dinonaktifkan.');
    }
}
