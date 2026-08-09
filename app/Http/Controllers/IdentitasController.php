<?php

namespace App\Http\Controllers;

use App\Http\Requests\Identitas\UpdateIdentitasRequest;
use App\Models\Identitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IdentitasController extends Controller
{
    /**
     * The `identitas` table is a single-row settings record (no primary
     * key in the legacy schema), so this is a settings-style edit page
     * rather than a list — there's nothing to create or delete.
     */
    public function edit(): View
    {
        $identitas = Identitas::first() ?? new Identitas;

        return view('identitas.edit', compact('identitas'));
    }

    public function update(UpdateIdentitasRequest $request): RedirectResponse
    {
        $identitas = Identitas::first();

        if ($identitas) {
            $identitas->update($request->validated());
        } else {
            Identitas::create($request->validated());
        }

        return redirect()->route('identitas.edit')->with('status', 'Identitas institusi berhasil disimpan.');
    }
}
