<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tagihan\GenerateTagihanRequest;
use App\Http\Requests\Tagihan\StoreTagihanRequest;
use App\Models\Bipot;
use App\Models\BipotNama;
use App\Models\Cicilan;
use App\Models\GradeIPK;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\KrsRemedial;
use App\Models\Mhsw;
use App\Models\PraktekKerja;
use App\Models\Prodi;
use App\Models\Ta;
use App\Models\Tagihan;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /**
     * A student's bill lines for a term — intended for BAK/keuangan staff.
     */
    public function index(Request $request): View
    {
        if (! $request->filled('MhswID') || ! $request->filled('TahunID')) {
            return view('tagihan.search');
        }

        $request->validate([
            'MhswID' => ['required', 'string', 'exists:mhsw,MhswID'],
            'TahunID' => ['required', 'string'],
        ]);

        $mhsw = Mhsw::findOrFail($request->string('MhswID'));
        $tahunId = $request->string('TahunID')->toString();

        $tagihan = Tagihan::where('MhswID', $mhsw->MhswID)
            ->where('TahunID', $tahunId)
            ->where('NA', 'N')
            ->with('bipotNama')
            ->orderBy('BIPOTNamaID')
            ->get();

        $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();

        $cicilan = Cicilan::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')
            ->orderBy('Urutan')->get();

        return view('tagihan.index', [
            'mhsw' => $mhsw,
            'tahunId' => $tahunId,
            'tagihan' => $tagihan,
            'khs' => $khs,
            'cicilan' => $cicilan,
            'bipotNama' => BipotNama::orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreTagihanRequest $request): RedirectResponse
    {
        $tagihan = DB::transaction(function () use ($request) {
            $mhsw = Mhsw::findOrFail($request->string('MhswID'));

            $tagihan = new Tagihan($request->validated());
            $tagihan->BIPOTMhswID = Tagihan::nextId();
            $tagihan->KodeID = $mhsw->KodeID;
            $tagihan->MhswID = $mhsw->MhswID;
            $tagihan->Prodi = $mhsw->ProdiID ?? '';
            $tagihan->NamaMhs = $mhsw->Nama ?? '';
            $tagihan->Draft = 'N';
            $tagihan->save();

            Khs::recalculateSaldo($mhsw->MhswID, $request->string('TahunID')->toString());

            return $tagihan;
        });

        return back()->with('status', "Tagihan berhasil ditambahkan (BIPOTMhswID: {$tagihan->BIPOTMhswID}).");
    }

    public function destroy(Tagihan $tagihan): RedirectResponse
    {
        abort_if($tagihan->Dibayar > 0, 422, 'Tagihan yang sudah ada pembayarannya tidak bisa dihapus.');

        DB::transaction(function () use ($tagihan) {
            $tagihan->update(['NA' => 'Y']);
            Khs::recalculateSaldo($tagihan->MhswID, $tagihan->TahunID);
        });

        return back()->with('status', 'Tagihan berhasil dibatalkan.');
    }

    /**
     * Picker page for the batch bill-generation engine.
     */
    public function generateForm(): View
    {
        return view('tagihan.generate', [
            'tahun' => Tahun::orderByDesc('TahunID')->get(),
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
            'bipot' => Bipot::where('NA', 'N')->orderByDesc('Tahun')->orderBy('Nama')->get(),
        ]);
    }

    /**
     * Batch-generate bill lines for every student enrolled (has a Khs row)
     * in the given term/prodi, from the chosen Bipot scheme's automatic
     * (`Otomatis='Y'`) line-item templates. Mirrors the intent of legacy
     * `keu/prosesbipot.php`, simplified: flat / per-SKS / per-matakuliah
     * amount rules and StatusMhswID/StatusAwalID/GradeIPK/Remedial/
     * PraktekKerja/PerSkripsi condition filters are supported; PerSKSPraktek,
     * PerLab, and script-based rules (`GunakanScript`) are not — those
     * templates are skipped with a note in the result count.
     */
    public function generate(GenerateTagihanRequest $request): RedirectResponse
    {
        $tahunId = $request->string('TahunID')->toString();
        $prodiId = $request->string('ProdiID')->toString();
        $bipot = Bipot::with('items')->findOrFail($request->integer('BIPOTID'));

        $mahasiswa = Khs::where('TahunID', $tahunId)->where('ProdiID', $prodiId)
            ->with('mahasiswa')->get()
            ->pluck('mahasiswa')->filter();

        $items = $bipot->items->where('NA', 'N')->where('Otomatis', 'Y')
            ->where('PerSKSPraktek', 'N')->where('PerLab', 'N')->where('GunakanScript', '!=', 'Y');

        $dibuat = 0;

        DB::transaction(function () use ($mahasiswa, $items, $tahunId, &$dibuat) {
            $affected = [];

            foreach ($mahasiswa as $mhsw) {
                foreach ($items as $item) {
                    if (Tagihan::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)
                        ->where('BIPOT2ID', $item->BIPOT2ID)->where('NA', 'N')->exists()) {
                        continue;
                    }

                    if (filled($item->StatusMhswID) && $item->StatusMhswID !== $mhsw->StatusMhswID) {
                        continue;
                    }
                    if (filled($item->StatusAwalID) && $item->StatusAwalID !== $mhsw->StatusAwalID) {
                        continue;
                    }
                    if ($item->GunakanGradeIPK === 'Y' && filled($item->GradeIPK)) {
                        $grade = GradeIPK::find($item->GradeIPK);
                        if ($grade && ! ((float) $mhsw->IPK >= (float) $grade->IPKMin && (float) $mhsw->IPK <= (float) $grade->IPKMax)) {
                            continue;
                        }
                    }
                    if ($item->PraktekKerja === 'Y' && ! PraktekKerja::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->exists()) {
                        continue;
                    }
                    if ($item->PerSkripsi === 'Y' && ! Ta::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->exists()) {
                        continue;
                    }
                    if ($item->Remedial === 'Y' && ! KrsRemedial::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->exists()) {
                        continue;
                    }

                    $krsAktif = Krs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->get();

                    if ($item->PerSKS === 'Y') {
                        $jumlah = (int) $krsAktif->sum('SKS');
                        $besar = $item->Jumlah;
                    } elseif ($item->PerMataKuliah === 'Y') {
                        $jumlah = $krsAktif->count();
                        $besar = $item->Jumlah;
                    } else {
                        $jumlah = 1;
                        $besar = $item->Jumlah;
                    }

                    if ($jumlah <= 0) {
                        continue;
                    }

                    $tagihan = new Tagihan([
                        'BIPOTNamaID' => $item->BIPOTNamaID,
                        'TrxID' => $item->TrxID,
                        'Jumlah' => $jumlah,
                        'Besar' => $besar,
                        'Draft' => 'N',
                    ]);
                    $tagihan->BIPOTMhswID = Tagihan::nextId();
                    $tagihan->KodeID = $mhsw->KodeID;
                    $tagihan->MhswID = $mhsw->MhswID;
                    $tagihan->TahunID = $tahunId;
                    $tagihan->Prodi = $mhsw->ProdiID ?? '';
                    $tagihan->NamaMhs = $mhsw->Nama ?? '';
                    $tagihan->BIPOT2ID = $item->BIPOT2ID;
                    $tagihan->save();

                    $affected[$mhsw->MhswID] = true;
                    $dibuat++;
                }
            }

            foreach (array_keys($affected) as $mhswId) {
                Khs::recalculateSaldo($mhswId, $tahunId);
            }
        });

        return back()->with('status', "Generate tagihan selesai: {$dibuat} tagihan baru dibuat untuk ".$mahasiswa->count()." mahasiswa (skema: {$bipot->Nama}).");
    }
}
