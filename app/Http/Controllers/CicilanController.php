<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cicilan\StoreCicilanRequest;
use App\Models\Cicilan;
use Illuminate\Http\RedirectResponse;

/**
 * Installment ("cicilan") schedule management, reached from the Tagihan
 * (bill-line) admin page for a given student/term. Mirrors legacy
 * `modules/mhsw/mhswbaru.cicilan.php`.
 */
class CicilanController extends Controller
{
    public function store(StoreCicilanRequest $request): RedirectResponse
    {
        $item = new Cicilan($request->validated());
        $item->CicilanID = Cicilan::nextId();
        $item->save();

        return back()->with('status', 'Cicilan berhasil ditambahkan.');
    }

    public function markPaid(Cicilan $cicilan): RedirectResponse
    {
        abort_if($cicilan->SudahDibayar === 'Y', 422, 'Cicilan ini sudah ditandai lunas.');

        $cicilan->SudahDibayar = 'Y';
        $cicilan->TanggalDibayar = now();
        $cicilan->save();

        return back()->with('status', 'Cicilan berhasil ditandai lunas.');
    }

    public function destroy(Cicilan $cicilan): RedirectResponse
    {
        abort_if($cicilan->SudahDibayar === 'Y', 422, 'Cicilan yang sudah lunas tidak dapat dihapus.');

        $cicilan->update(['NA' => 'Y']);

        return back()->with('status', 'Cicilan berhasil dihapus.');
    }
}
