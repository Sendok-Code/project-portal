<?php

namespace App\Http\Controllers;

use App\Models\Identitas;
use App\Models\Jenjang;
use App\Models\Krs;
use App\Models\SkpiPt;
use App\Models\SkpiProdi;
use App\Models\Wisudawan;
use App\Models\Xkul;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Printable graduation documents — mirrors legacy `baa/wisuda.ijazah_new.php`
 * (the real diploma template — NOT `wisuda.ijazah2.php`, which despite its
 * name renders the transcript), `wisuda.skpi.php`, `wisuda.buku.php`, and
 * `wisuda.beritaacara.php` (a static uploaded-photo embed with no
 * generation logic of its own). All HTML-for-print except the berita acara
 * embed. Numbering stays on the fields WisudawanAdminController::validasi()
 * already sets (NomerSeri/NomerTranskrip) — PIN (national ijazah number,
 * manually entered once Dikti issues it) is preferred over the derived
 * number when present, matching legacy.
 */
class WisudaDokumenController extends Controller
{
    private function loadWisudawan(Wisudawan $wisudawan): Wisudawan
    {
        return tap($wisudawan)->load(['mahasiswa.prodi.fakultas', 'mahasiswa.prodi.jenjang', 'wisuda']);
    }

    public function ijazah(Wisudawan $wisudawan): View
    {
        abort_unless($wisudawan->Valid === 'Y', 422, 'Wisudawan ini belum divalidasi.');
        $wisudawan = $this->loadWisudawan($wisudawan);

        // No public verification portal exists in this port (out of scope,
        // same cut as the PMB self-service registration portal) — the QR
        // encodes identifying text rather than a working verification URL.
        $qr = QrCode::size(120)->generate("Ijazah\nNama: {$wisudawan->mahasiswa->Nama}\nNIM: {$wisudawan->MhswID}\nNo. Seri: {$wisudawan->NomerSeri}");

        return view('wisuda-dokumen.ijazah', [
            'wisudawan' => $wisudawan,
            'identitas' => Identitas::first(),
            'qr' => $qr,
        ]);
    }

    public function transkrip(Wisudawan $wisudawan): View
    {
        abort_unless($wisudawan->Valid === 'Y', 422, 'Wisudawan ini belum divalidasi.');
        $wisudawan = $this->loadWisudawan($wisudawan);

        $krs = Krs::where('MhswID', $wisudawan->MhswID)->where('Final', 'Y')->where('NA', 'N')
            ->orderBy('TahunID')->orderBy('MKKode')->get();

        return view('wisuda-dokumen.transkrip', [
            'wisudawan' => $wisudawan,
            'identitas' => Identitas::first(),
            'krs' => $krs,
        ]);
    }

    public function skpi(Wisudawan $wisudawan): View
    {
        abort_unless($wisudawan->Valid === 'Y', 422, 'Wisudawan ini belum divalidasi.');
        $wisudawan = $this->loadWisudawan($wisudawan);
        $prodiId = $wisudawan->mahasiswa->ProdiID ?? '';

        $qr = QrCode::size(100)->generate("SKPI\nNama: {$wisudawan->mahasiswa->Nama}\nNIM: {$wisudawan->MhswID}");

        return view('wisuda-dokumen.skpi', [
            'wisudawan' => $wisudawan,
            'identitas' => Identitas::first(),
            'skpiPt' => SkpiPt::find('UBH'),
            'skpiProdi' => SkpiProdi::find($prodiId),
            'prestasi' => Xkul::where('MhswID', $wisudawan->MhswID)->where('SKPI', 1)->get(),
            'qr' => $qr,
        ]);
    }

    public function buku(\App\Models\Wisuda $wisuda): View
    {
        $wisudawan = Wisudawan::where('WisudaID', $wisuda->WisudaID)->where('Valid', 'Y')
            ->with(['mahasiswa.prodi.jenjang'])
            ->orderBy('MhswID')
            ->get();

        return view('wisuda-dokumen.buku', compact('wisuda', 'wisudawan'));
    }

    public function beritaAcara(Wisudawan $wisudawan): View|Response
    {
        $path = "berita_acara/{$wisudawan->MhswID}.jpg";

        if (Storage::disk('local')->exists($path)) {
            return response(Storage::disk('local')->get($path))->header('Content-Type', 'image/jpeg');
        }

        return view('wisuda-dokumen.berita-acara-upload', [
            'wisudawan' => $this->loadWisudawan($wisudawan),
        ]);
    }

    public function uploadBeritaAcara(Request $request, Wisudawan $wisudawan): RedirectResponse
    {
        $request->validate(['foto' => ['required', 'image', 'max:5120']]);

        Storage::disk('local')->putFileAs('berita_acara', $request->file('foto'), "{$wisudawan->MhswID}.jpg");

        return redirect()->route('wisuda-dokumen.berita-acara', $wisudawan);
    }
}
