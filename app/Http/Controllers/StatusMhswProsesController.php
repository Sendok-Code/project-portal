<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusMhswProses\StoreStatusMhswProsesRequest;
use App\Models\Khs;
use App\Models\Mhsw;
use App\Models\ProsesStatusMhsw;
use App\Models\StatusMhsw;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BAA-side direct/general student status changes (active, nonaktif, DO,
 * keluar, lulus, etc — anything other than cuti, which has its own
 * request-driven workflow via AjuanCuti/StatusCutiController). Mirrors
 * legacy `baa/statusmhsw.php`.
 */
class StatusMhswProsesController extends Controller
{
    public function index(Request $request): View
    {
        $riwayat = ProsesStatusMhsw::query()
            ->with(['mahasiswa', 'statusLama', 'statusBaru'])
            ->when($request->filled('MhswID'), fn ($q) => $q->where('MhswID', 'like', '%'.$request->string('MhswID').'%'))
            ->when($request->filled('StatusMhswID'), fn ($q) => $q->where('StatusMhswID', $request->string('StatusMhswID')))
            ->orderByDesc('TglBuat')
            ->paginate(25)
            ->withQueryString();

        return view('status-mhsw.index', [
            'riwayat' => $riwayat,
            'statusMhsw' => StatusMhsw::orderBy('Nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('status-mhsw.create', [
            'statusMhsw' => StatusMhsw::where('StatusMhswID', '!=', 'C')->orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreStatusMhswProsesRequest $request): RedirectResponse
    {
        $mhsw = Mhsw::where('MhswID', $request->string('MhswID'))->firstOrFail();

        abort_if($mhsw->StatusMhswID === $request->string('StatusMhswID')->toString(), 422, 'Status baru tidak boleh sama dengan status saat ini.');

        DB::transaction(function () use ($request, $mhsw) {
            ProsesStatusMhsw::create([
                'Tanggal' => $request->date('Tanggal'),
                'TahunID' => $request->string('TahunID')->toString(),
                'SK' => $request->string('SK')->toString(),
                'Perihal' => $request->string('Perihal')->toString(),
                'MhswID' => $mhsw->MhswID,
                'StatusMhswLama' => $mhsw->StatusMhswID,
                'StatusMhswID' => $request->string('StatusMhswID')->toString(),
                'Pejabat' => $request->string('Pejabat')->toString(),
                'Jabatan' => $request->string('Jabatan')->toString(),
                'Keterangan' => $request->string('Keterangan')->toString(),
                'LoginBuat' => 'system',
                'LoginEdit' => 'system',
            ]);

            Khs::applyStatusChange($mhsw->MhswID, $request->string('TahunID')->toString(), $request->string('StatusMhswID')->toString());
        });

        return redirect()->route('status-mhsw.index')->with('status', 'Status mahasiswa berhasil diubah.');
    }
}
