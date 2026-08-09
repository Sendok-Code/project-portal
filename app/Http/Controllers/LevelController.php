<?php

namespace App\Http\Controllers;

use App\Http\Requests\Level\StoreLevelRequest;
use App\Http\Requests\Level\UpdateLevelRequest;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Staff role catalog (table `level`). Superuser-only, mirroring legacy
 * `sysusr.php`'s LevelID=1 restriction — see EnsureStaffIsSuperuser.
 */
class LevelController extends Controller
{
    public function index(): View
    {
        return view('level.index', [
            'level' => Level::where('NA', 'N')->orderBy('LevelID')->get(),
        ]);
    }

    public function store(StoreLevelRequest $request): RedirectResponse
    {
        $level = new Level($request->validated());
        $level->LevelID = Level::nextId();
        $level->save();

        return redirect()->route('level.index')->with('status', 'Level berhasil ditambahkan.');
    }

    public function update(UpdateLevelRequest $request, Level $level): RedirectResponse
    {
        $level->update($request->validated());

        return redirect()->route('level.index')->with('status', 'Level berhasil diperbarui.');
    }

    public function destroy(Level $level): RedirectResponse
    {
        abort_if($level->karyawan()->where('NA', 'N')->exists(), 422, 'Level ini masih dipakai oleh karyawan aktif.');

        $level->update(['NA' => 'Y']);

        return redirect()->route('level.index')->with('status', 'Level berhasil dinonaktifkan.');
    }
}
