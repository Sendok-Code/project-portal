<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisLibur\StoreJenisLiburRequest;
use App\Http\Requests\JenisLibur\UpdateJenisLiburRequest;
use App\Models\JenisLibur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenisLiburController extends Controller
{
    public function index(Request $request): View
    {
        $jenisLibur = JenisLibur::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('hariLibur')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('jenislibur.index', compact('jenisLibur'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('jenislibur.index');
    }

    public function store(StoreJenisLiburRequest $request): RedirectResponse
    {
        JenisLibur::create($request->validated());

        return redirect()->route('jenislibur.index')->with('status', 'Jenis libur berhasil ditambahkan.');
    }

    public function edit(JenisLibur $jenisLibur): RedirectResponse
    {
        return redirect()->route('jenislibur.index');
    }

    public function update(UpdateJenisLiburRequest $request, JenisLibur $jenisLibur): RedirectResponse
    {
        $jenisLibur->update($request->validated());

        return redirect()->route('jenislibur.index')->with('status', 'Jenis libur berhasil diperbarui.');
    }

    public function destroy(JenisLibur $jenisLibur): RedirectResponse
    {
        $jenisLibur->update(['NA' => 'Y']);

        return redirect()->route('jenislibur.index')->with('status', 'Jenis libur berhasil dinonaktifkan.');
    }
}
