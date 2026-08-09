<?php

namespace App\Http\Controllers;

use App\Http\Requests\Keskul\ProcessXkulRequest;
use App\Models\Prodi;
use App\Models\Xkul;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side Keskul approval: review a student's submitted
 * activities, approve/reject each with a required rejection reason, and
 * flag approved ones for SKPI inclusion. Mirrors legacy
 * `keskul/keskul.daftar.php` + `keskul/ajx/xkul.admin.proses.php`.
 */
class KeskulAdminController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = Xkul::query()
            ->selectRaw('MhswID, COUNT(*) as total, SUM(kes_status = 0) as menunggu, SUM(kes_status = 1) as disetujui, SUM(kes_status = 2) as ditolak, SUM(CASE WHEN kes_status = 1 THEN kes_nilai ELSE 0 END) as poin')
            ->with('mahasiswa.prodi')
            ->groupBy('MhswID')
            ->when($request->filled('ProdiID'), function ($q) use ($request) {
                $q->whereHas('mahasiswa', fn ($sub) => $sub->where('ProdiID', $request->string('ProdiID')));
            })
            ->when($request->string('status')->toString() === 'menunggu', function ($q) {
                $q->havingRaw('menunggu > 0');
            })
            ->orderBy('MhswID')
            ->paginate(25)
            ->withQueryString();

        return view('keskul-admin.index', [
            'mahasiswa' => $mahasiswa,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function show(string $mhswId): View
    {
        $xkul = Xkul::where('MhswID', $mhswId)
            ->with(['unsur', 'subUnsur', 'subSubUnsur', 'butir', 'mahasiswa.prodi'])
            ->orderByDesc('kes_pengajuan')
            ->get();

        abort_if($xkul->isEmpty(), 404);

        return view('keskul-admin.show', [
            'mhswId' => $mhswId,
            'mahasiswa' => $xkul->first()->mahasiswa,
            'xkul' => $xkul,
            'totalDisetujui' => $xkul->where('kes_status', 1)->sum('kes_nilai'),
        ]);
    }

    public function process(ProcessXkulRequest $request, Xkul $xkul): RedirectResponse
    {
        $xkul->update($request->validated());

        return back()->with('status', 'Kegiatan berhasil diproses.');
    }
}
