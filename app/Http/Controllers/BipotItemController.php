<?php

namespace App\Http\Controllers;

use App\Http\Requests\BipotItem\StoreBipotItemRequest;
use App\Http\Requests\BipotItem\UpdateBipotItemRequest;
use App\Models\Bipot;
use App\Models\BipotItem;
use Illuminate\Http\RedirectResponse;

/**
 * Line-item templates (`bipot2`) within a Bipot scheme — the rules the
 * batch Tagihan-generation engine reads to create each student's actual
 * bill lines. Mirrors legacy `_atur.masterbipot.php`'s item editor.
 */
class BipotItemController extends Controller
{
    public function store(StoreBipotItemRequest $request, Bipot $bipot): RedirectResponse
    {
        $item = new BipotItem($request->validated());
        $item->BIPOT2ID = BipotItem::nextId();
        $item->BIPOTID = $bipot->BIPOTID;
        $item->save();

        return redirect()->route('bipot.show', $bipot)->with('status', 'Komponen biaya berhasil ditambahkan.');
    }

    public function update(UpdateBipotItemRequest $request, BipotItem $bipotItem): RedirectResponse
    {
        $bipotItem->update($request->validated());

        return redirect()->route('bipot.show', $bipotItem->BIPOTID)->with('status', 'Komponen biaya berhasil diperbarui.');
    }

    public function destroy(BipotItem $bipotItem): RedirectResponse
    {
        $bipotId = $bipotItem->BIPOTID;
        $bipotItem->update(['NA' => 'Y']);

        return redirect()->route('bipot.show', $bipotId)->with('status', 'Komponen biaya berhasil dihapus.');
    }
}
