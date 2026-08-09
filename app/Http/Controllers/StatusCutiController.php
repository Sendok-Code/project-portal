<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusCuti\ProsesStatusCutiRequest;
use App\Models\AjuanCuti;
use App\Models\Khs;
use App\Models\ProsesStatusMhsw;
use App\Models\Prodi;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BAA-side processing of student cuti (academic leave) requests. Mirrors
 * legacy `baa/statuscuti.php`. The student-facing request side is
 * AjuanCutiController.
 */
class StatusCutiController extends Controller
{
    public function index(Request $request): View
    {
        $ajuan = AjuanCuti::query()
            ->with(['mahasiswa', 'prodi', 'program', 'statusLama', 'statusBaru'])
            ->when($request->filled('MhswID'), fn ($q) => $q->where('MhswID', 'like', '%'.$request->string('MhswID').'%'))
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('ProgramID'), fn ($q) => $q->where('ProgramID', $request->string('ProgramID')))
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('Diproses'), fn ($q) => $q->where('Diproses', $request->string('Diproses')))
            ->orderByDesc('TanggalBuat')
            ->paginate(25)
            ->withQueryString();

        return view('status-cuti.index', [
            'ajuan' => $ajuan,
            'prodi' => Prodi::orderBy('Nama')->get(),
            'program' => Program::orderBy('Nama')->get(),
        ]);
    }

    public function edit(AjuanCuti $statusCuti): View
    {
        $statusCuti->load(['mahasiswa', 'statusLama', 'statusBaru']);

        return view('status-cuti.edit', ['ajuan' => $statusCuti]);
    }

    public function update(ProsesStatusCutiRequest $request, AjuanCuti $statusCuti): RedirectResponse
    {
        abort_if($statusCuti->Diproses === 'Y', 422, 'Pengajuan ini sudah diproses sebelumnya.');

        DB::transaction(function () use ($request, $statusCuti) {
            $statusCuti->update(['Diproses' => 'Y']);

            ProsesStatusMhsw::create([
                'Tanggal' => $request->date('Tanggal'),
                'TahunID' => $statusCuti->TahunID,
                'SK' => $request->string('SK')->toString(),
                'Perihal' => $request->string('Perihal')->toString(),
                'MhswID' => $statusCuti->MhswID,
                'StatusMhswLama' => $statusCuti->StatusMhswLama,
                'StatusMhswID' => $statusCuti->StatusMhswID,
                'Pejabat' => $request->string('Pejabat')->toString(),
                'Jabatan' => $request->string('Jabatan')->toString(),
                'Keterangan' => $request->string('Keterangan')->toString(),
                'LoginBuat' => 'system',
                'LoginEdit' => 'system',
            ]);

            Khs::applyStatusChange($statusCuti->MhswID, $statusCuti->TahunID, $statusCuti->StatusMhswID, cancelKrs: true);
        });

        return redirect()->route('status-cuti.index')->with('status', 'Pengajuan cuti berhasil diproses.');
    }
}
