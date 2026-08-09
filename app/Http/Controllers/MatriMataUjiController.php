<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatriMataUji\SaveMatriMataUjiRequest;
use App\Models\MatriMataUji;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Reference list of bridging-subject topics — staff master data, mirrors
 * JenisPresensiController's modal-CRUD pattern.
 */
class MatriMataUjiController extends Controller
{
    public function index(): View
    {
        return view('matri-mata-uji.index', [
            'matriMataUji' => MatriMataUji::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function store(SaveMatriMataUjiRequest $request): RedirectResponse
    {
        MatriMataUji::create($request->validated() + ['NA' => 'N']);

        return redirect()->route('matri-mata-uji.index')->with('status', 'Mata uji matrikulasi berhasil ditambahkan.');
    }

    public function update(SaveMatriMataUjiRequest $request, MatriMataUji $matriMataUji): RedirectResponse
    {
        $matriMataUji->update($request->validated());

        return redirect()->route('matri-mata-uji.index')->with('status', 'Mata uji matrikulasi berhasil diperbarui.');
    }

    public function destroy(MatriMataUji $matriMataUji): RedirectResponse
    {
        $matriMataUji->update(['NA' => 'Y']);

        return redirect()->route('matri-mata-uji.index')->with('status', 'Mata uji matrikulasi berhasil dinonaktifkan.');
    }
}
