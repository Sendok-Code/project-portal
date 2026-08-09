<?php

namespace App\Http\Controllers;

use App\Http\Requests\Akun\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Self-service account settings — currently just password change. Shared
 * across the mhsw and dosen guards (identical logic either way, both
 * models expose the same checkPassword()/Password mutator interface) —
 * mirrors legacy `mhsw/mhswpwd.php` and `dosen/dsnpwd.php`. Both allowed a
 * 4-character minimum; this uses 6, since that's only a going-forward
 * validation rule, not a stored-data format that needs to match old
 * records.
 */
class AkunController extends Controller
{
    public function editPassword(): View
    {
        return view('akun.password');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $guard = $this->activeGuard();
        $user = Auth::guard($guard)->user();

        if (! $user->checkPassword($request->string('current_password'))) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->Password = $request->string('password')->toString();
        $user->save();

        return back()->with('status', 'Password berhasil diubah.');
    }

    private function activeGuard(): string
    {
        return Auth::guard('dosen')->check() ? 'dosen' : 'mhsw';
    }
}
