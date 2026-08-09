<?php

namespace App\Http\Controllers;

use App\Http\Requests\WisudawanAdmin\UpdatePrasyaratRequest;
use App\Models\Khs;
use App\Models\ProsesStatusMhsw;
use App\Models\WisudaPrasyarat;
use App\Models\Wisudawan;
use App\Models\Xkul;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side per-student graduation clearance verification: check off
 * the prasyarat checklist, then validate the registration — which locks it
 * and auto-generates the diploma/transcript numbering. Mirrors legacy
 * `baa/wisuda.wan.php`'s clearance-gate + numbering logic.
 */
class WisudawanAdminController extends Controller
{
    public function edit(Wisudawan $wisudawan): View
    {
        $wisudawan->load(['mahasiswa.prodi.jenjang', 'mahasiswa.program', 'wisuda']);

        $keskulPoin = Xkul::approvedPoints($wisudawan->MhswID);
        $jenjangID = $wisudawan->mahasiswa->prodi->JenjangID ?? '';
        $programID = $wisudawan->mahasiswa->ProgramID ?? '';
        // D3 (JenjangID 'B') and Magister/Profesi (ProgramID 'M'/'P') are
        // waived from the 60-point Keskul threshold, mirroring legacy
        // `baa/wisuda.wan.php`'s waiver conditions.
        $keskulWaived = $jenjangID === 'B' || in_array($programID, ['M', 'P'], true);

        return view('wisudawan-admin.edit', [
            'wisudawan' => $wisudawan,
            'prasyarat' => WisudaPrasyarat::where('NA', 'N')->orderBy('Nama')->get(),
            'dipilih' => array_filter(explode(',', (string) $wisudawan->Prasyarat)),
            'keskulPoin' => $keskulPoin,
            'keskulWaived' => $keskulWaived,
        ]);
    }

    public function updatePrasyarat(UpdatePrasyaratRequest $request, Wisudawan $wisudawan): RedirectResponse
    {
        abort_if($wisudawan->Valid === 'Y', 422, 'Pendaftaran wisuda ini sudah divalidasi.');

        $dipilih = $request->array('Prasyarat');
        $totalAktif = WisudaPrasyarat::where('NA', 'N')->count();

        $wisudawan->Prasyarat = implode(',', $dipilih);
        $wisudawan->PrasyaratLengkap = ($totalAktif > 0 && count($dipilih) >= $totalAktif) ? 'Y' : 'N';
        $wisudawan->save();

        return back()->with('status', 'Checklist prasyarat berhasil disimpan.');
    }

    /**
     * Lock the registration, auto-generate diploma/transcript numbering, and
     * flip the student's academic status to Lulus ('L') — using the same
     * audited pathway (ProsesStatusMhsw row + Khs::applyStatusChange) the
     * manual status-change screen (StatusMhswProsesController) uses, rather
     * than a silent field write. Legacy also hard-blocks here on Bebas
     * Pustaka/Bebas SPP (subsystems that don't exist in this port — staff
     * can cover the same ground via the generic prasyarat checklist) and on
     * the 60-point Keskul threshold. Keskul points ARE tracked (see
     * `edit()`), but kept informational rather than a hard gate for
     * consistency with the other clearance checks — staff can see the
     * shortfall and decide.
     */
    public function validasi(Wisudawan $wisudawan): RedirectResponse
    {
        abort_if($wisudawan->Valid === 'Y', 422, 'Pendaftaran wisuda ini sudah divalidasi.');
        abort_unless($wisudawan->PrasyaratLengkap === 'Y', 422, 'Seluruh prasyarat wisuda harus dipenuhi terlebih dahulu.');

        DB::transaction(function () use ($wisudawan) {
            $seri = Wisudawan::where('WisudaID', $wisudawan->WisudaID)->where('Valid', 'Y')->count() + 1;
            $prodiId = $wisudawan->mahasiswa->ProdiID ?? '-';

            $wisudawan->Seri = $seri;
            $wisudawan->NomerIjazah = "{$wisudawan->WisudaID}/{$seri}/{$prodiId}";
            $wisudawan->NomerTranskrip = "T-{$wisudawan->WisudaID}/{$seri}/{$prodiId}";
            $wisudawan->NomerSeri = (string) $seri;
            $wisudawan->Ijazah = 'Y';
            $wisudawan->Valid = 'Y';
            $wisudawan->save();

            $mhsw = $wisudawan->mahasiswa;
            $statusLama = $mhsw->StatusMhswID;

            if ($statusLama !== 'L') {
                $staff = Auth::guard('karyawan')->user();

                // LoginBuat/LoginEdit are intentionally excluded from
                // ProsesStatusMhsw::$fillable (audit columns, same
                // convention as Mhsw/Dosen/Jadwal) — ::create() would
                // silently drop them, so set them directly instead.
                $log = new ProsesStatusMhsw([
                    'Tanggal' => now(),
                    'TahunID' => $wisudawan->TahunID,
                    'SK' => $wisudawan->NomerIjazah,
                    'Perihal' => 'Validasi Wisuda',
                    'MhswID' => $wisudawan->MhswID,
                    'StatusMhswLama' => $statusLama,
                    'StatusMhswID' => 'L',
                    'Pejabat' => $staff->Nama ?? '',
                    'Jabatan' => $staff->Jabatan ?? '',
                    'Keterangan' => "Status diperbarui otomatis saat validasi wisuda periode {$wisudawan->WisudaID}.",
                ]);
                $log->LoginBuat = $staff->Login ?: 'system';
                $log->LoginEdit = $staff->Login ?: 'system';
                $log->save();

                Khs::applyStatusChange($wisudawan->MhswID, $wisudawan->TahunID, 'L');
            }
        });

        return back()->with('status', 'Pendaftaran wisuda berhasil divalidasi. Nomor ijazah/transkrip telah diterbitkan.');
    }

    /**
     * Record the national ijazah number (PIN) once Dikti issues it — a
     * manual entry, not generated by this system. Mirrors legacy's ijazah
     * template preferring `wisudawan.PIN` over the derived transcript-based
     * number whenever it's been filled in.
     */
    public function updatePin(Request $request, Wisudawan $wisudawan): RedirectResponse
    {
        abort_unless($wisudawan->Valid === 'Y', 422, 'Pendaftaran wisuda ini harus divalidasi terlebih dahulu.');

        $request->validate(['PIN' => ['nullable', 'string', 'max:50']]);

        $wisudawan->PIN = $request->string('PIN')->toString();
        $wisudawan->save();

        return back()->with('status', 'Nomor ijazah nasional (PIN) berhasil disimpan.');
    }
}
