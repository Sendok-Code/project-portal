<?php

use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // One shared login page serves all three guards (mhsw, dosen,
        // karyawan), so every guest redirect goes to the same place.
        $middleware->redirectGuestsTo(fn () => route('login'));

        // If a user is already logged into one of the three guards and
        // hits /login, send them to their own dashboard instead of the
        // framework default ('/' — this app has no 'dashboard'/'home'
        // named route). Priority mirrors LoginController@store: karyawan,
        // dosen, mhsw.
        RedirectIfAuthenticated::redirectUsing(function () {
            if (Auth::guard('karyawan')->check()) {
                return route('admin.dashboard');
            }
            if (Auth::guard('dosen')->check()) {
                return route('dosen.dashboard');
            }

            return route('mahasiswa.dashboard');
        });

        $middleware->alias([
            'superuser' => \App\Http\Middleware\EnsureStaffIsSuperuser::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
