<?php

namespace App\Http\Controllers;

use App\Http\Requests\Alumni\StoreAlumniKerjaRequest;
use App\Http\Requests\Alumni\UpdateAlumniRequest;
use App\Models\Alumni;
use App\Models\AlumniKerja;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Self-service alumni profile — a graduated student (still logged in via
 * the same mhsw guard, since Mhsw rows persist after graduation) can edit
 * their own contact info and employment history. Mirrors legacy
 * `baa/alumni.edt.php` / `alumni.edt.pekerjaan.php` in self-service mode
 * (_LevelID==121).
 */
class AlumniProfileController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $alumni = Alumni::where('MhswID', $mhsw->MhswID)->with('pekerjaan')->first();

        return view('alumni-profile.index', compact('mhsw', 'alumni'));
    }

    public function update(UpdateAlumniRequest $request): RedirectResponse
    {
        $alumni = $this->ownAlumni();

        $alumni->update($request->validated());

        return back()->with('status', 'Profil alumni berhasil diperbarui.');
    }

    public function storeKerja(StoreAlumniKerjaRequest $request): RedirectResponse
    {
        $alumni = $this->ownAlumni();

        $kerja = new AlumniKerja($request->validated());
        $kerja->AlumniKerjaID = AlumniKerja::nextId();
        $kerja->MhswID = $alumni->MhswID;
        $kerja->save();

        return back()->with('status', 'Riwayat pekerjaan berhasil ditambahkan.');
    }

    public function destroyKerja(AlumniKerja $alumniKerja): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($alumniKerja->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }

        $alumniKerja->update(['NA' => 'Y']);

        return back()->with('status', 'Riwayat pekerjaan berhasil dihapus.');
    }

    protected function ownAlumni(): Alumni
    {
        $mhsw = Auth::guard('mhsw')->user();

        $alumni = Alumni::where('MhswID', $mhsw->MhswID)->first();
        abort_unless($alumni, 404, 'Profil alumni Anda belum tersedia.');

        return $alumni;
    }
}
