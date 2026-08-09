<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pembayaran\StorePembayaranRequest;
use App\Models\Khs;
use App\Models\Mhsw;
use App\Models\Pembayaran;
use App\Models\PembayaranDetail;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    /**
     * Payment history for a student — intended for BAK/keuangan staff.
     */
    public function index(Request $request): View
    {
        if (! $request->filled('MhswID')) {
            return view('pembayaran.search');
        }

        $request->validate(['MhswID' => ['required', 'string', 'exists:mhsw,MhswID']]);

        $mhsw = Mhsw::findOrFail($request->string('MhswID'));

        $pembayaran = Pembayaran::where('MhswID', $mhsw->MhswID)
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->orderByDesc('Tanggal')
            ->paginate(25)
            ->withQueryString();

        return view('pembayaran.index', compact('mhsw', 'pembayaran'));
    }

    /**
     * Form to record a new payment: lists the student's outstanding bill
     * lines for a term so staff can allocate the payment across them.
     */
    public function create(Request $request): View
    {
        $request->validate([
            'MhswID' => ['required', 'string', 'exists:mhsw,MhswID'],
            'TahunID' => ['required', 'string'],
        ]);

        $mhsw = Mhsw::findOrFail($request->string('MhswID'));
        $tahunId = $request->string('TahunID')->toString();

        $tagihanBelumLunas = Tagihan::where('MhswID', $mhsw->MhswID)
            ->where('TahunID', $tahunId)
            ->where('NA', 'N')
            ->where('TrxID', 1)
            ->whereRaw('Dibayar < (Jumlah * Besar)')
            ->with('bipotNama')
            ->orderBy('BIPOTNamaID')
            ->get();

        return view('pembayaran.create', compact('mhsw', 'tahunId', 'tagihanBelumLunas'));
    }

    public function store(StorePembayaranRequest $request): RedirectResponse
    {
        $pembayaran = DB::transaction(function () use ($request) {
            $mhsw = Mhsw::findOrFail($request->string('MhswID'));
            $tahunId = $request->string('TahunID')->toString();

            $alokasi = array_filter($request->array('alokasi'), fn ($jumlah) => $jumlah > 0);
            abort_if(empty($alokasi), 422, 'Tidak ada jumlah pembayaran yang dialokasikan.');

            $total = array_sum($alokasi);

            $pembayaran = new Pembayaran($request->validated());
            $pembayaran->BayarMhswID = Pembayaran::nextId();
            $pembayaran->KodeID = $mhsw->KodeID;
            $pembayaran->MhswID = $mhsw->MhswID;
            $pembayaran->TahunID = $tahunId;
            $pembayaran->TrxID = 1;
            $pembayaran->Jumlah = $total;
            $pembayaran->save();

            foreach ($alokasi as $bipotMhswId => $jumlah) {
                $tagihan = Tagihan::where('MhswID', $mhsw->MhswID)
                    ->where('TahunID', $tahunId)
                    ->where('NA', 'N')
                    ->lockForUpdate()
                    ->findOrFail((int) $bipotMhswId);

                $sisa = ($tagihan->Jumlah * $tagihan->Besar) - $tagihan->Dibayar;
                abort_if($jumlah > $sisa, 422, "Alokasi untuk tagihan {$tagihan->BIPOTMhswID} melebihi sisa tagihan.");

                $detail = new PembayaranDetail([
                    'BayarMhswID' => $pembayaran->BayarMhswID,
                    'BIPOTMhswID' => $tagihan->BIPOTMhswID,
                    'BIPOTNamaID' => $tagihan->BIPOTNamaID,
                    'Jumlah' => $jumlah,
                ]);
                $detail->BayarMhsw2ID = PembayaranDetail::nextId();
                $detail->save();

                $tagihan->increment('Dibayar', $jumlah);
            }

            Khs::recalculateSaldo($mhsw->MhswID, $tahunId);

            return $pembayaran;
        });

        return redirect()->route('pembayaran.show', $pembayaran)->with('status', 'Pembayaran berhasil dicatat.');
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load(['mahasiswa', 'detail.tagihan.bipotNama']);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        abort_if($pembayaran->NA === 'Y', 422, 'Pembayaran ini sudah dibatalkan sebelumnya.');

        DB::transaction(function () use ($pembayaran) {
            foreach ($pembayaran->detail as $detail) {
                $detail->tagihan?->decrement('Dibayar', $detail->Jumlah);
            }
            $pembayaran->update(['NA' => 'Y']);

            Khs::recalculateSaldo($pembayaran->MhswID, $pembayaran->TahunID);
        });

        return redirect()->route('pembayaran.index', ['MhswID' => $pembayaran->MhswID])
            ->with('status', 'Pembayaran berhasil dibatalkan.');
    }
}
