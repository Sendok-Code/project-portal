<?php

namespace App\Http\Controllers;

use App\Http\Requests\Karyawan\StoreKaryawanRequest;
use App\Http\Requests\Karyawan\UpdateKaryawanRequest;
use App\Models\Karyawan;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Staff account management (table `karyawan`) — the single backing table
 * legacy uses for every non-dosen, non-mhsw login. Superuser-only,
 * mirroring legacy `sysusr.php`'s LevelID=1 restriction.
 */
class KaryawanController extends Controller
{
    public function index(): View
    {
        return view('karyawan.index', [
            'karyawan' => Karyawan::where('NA', 'N')->with('level')->orderBy('Nama')->get(),
            'level' => Level::where('NA', 'N')->orderBy('LevelID')->get(),
        ]);
    }

    public function store(StoreKaryawanRequest $request): RedirectResponse
    {
        $karyawan = new Karyawan($request->safe()->except(['password', 'Login']));
        $karyawan->Login = $request->string('Login')->toString();
        $karyawan->password = $request->string('password')->toString();
        $karyawan->save();

        return redirect()->route('karyawan.index')->with('status', 'Akun staf berhasil ditambahkan.');
    }

    public function update(UpdateKaryawanRequest $request, Karyawan $karyawan): RedirectResponse
    {
        $karyawan->fill($request->safe()->except('password'));
        if ($request->filled('password')) {
            $karyawan->password = $request->string('password')->toString();
        }
        $karyawan->save();

        return redirect()->route('karyawan.index')->with('status', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan): RedirectResponse
    {
        abort_if($karyawan->Login === request()->user('karyawan')?->Login, 422, 'Tidak dapat menonaktifkan akun Anda sendiri.');

        $karyawan->update(['NA' => 'Y']);

        return redirect()->route('karyawan.index')->with('status', 'Akun staf berhasil dinonaktifkan.');
    }
}
