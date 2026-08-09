<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Dosen;
use App\Models\Karyawan;
use App\Models\Mhsw;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Single login entry point for all three account types (karyawan, dosen,
 * mhsw). Mirrors legacy `loginprc.php`'s `cek()`, which checks karyawan
 * first, then dosen, then mhsw against the one `Login` field submitted.
 */
class LoginController extends Controller
{
    public function create(): \Illuminate\View\View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $login = $request->string('Login');
        $password = $request->string('password');

        $karyawan = Karyawan::where('Login', $login)->where('NA', 'N')->first();
        if ($karyawan && $karyawan->checkPassword($password)) {
            $request->session()->regenerate();
            Auth::guard('karyawan')->login($karyawan, $request->boolean('remember'));
            $karyawan->update(['akses_terakhir' => now()]);

            return redirect()->intended(route('admin.dashboard'));
        }

        $dosen = Dosen::where('Login', $login)->first();
        if ($dosen && $dosen->checkPassword($password)) {
            $request->session()->regenerate();
            Auth::guard('dosen')->login($dosen, $request->boolean('remember'));

            return redirect()->intended(route('dosen.dashboard'));
        }

        $mhsw = Mhsw::where('Login', $login)->first();
        if ($mhsw && $mhsw->checkPassword($password)) {
            if ($mhsw->Blokir === 'Y') {
                return back()
                    ->withErrors(['Login' => 'Akun ini diblokir. Hubungi administrator.'])
                    ->onlyInput('Login');
            }

            $request->session()->regenerate();
            Auth::guard('mhsw')->login($mhsw, $request->boolean('remember'));

            return redirect()->intended(route('mahasiswa.dashboard'));
        }

        return back()
            ->withErrors(['Login' => 'Login atau kata sandi salah.'])
            ->onlyInput('Login');
    }
}
