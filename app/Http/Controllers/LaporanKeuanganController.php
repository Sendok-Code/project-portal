<?php

namespace App\Http\Controllers;

use App\Models\BipotNama;
use App\Models\Cicilan;
use App\Models\Khs;
use App\Models\Pembayaran;
use App\Models\PembayaranDetail;
use App\Models\Prodi;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BAK/Keuangan-side reporting suite (mirrors legacy `keu/lapkeu.*.php`). All
 * reports render as plain HTML tables rather than PDF/Excel binaries — same
 * standing scope cut as the rest of this port. Reports that queried the
 * external `ubh_bank` gateway-staging schema (bayartablebank, the two
 * trx_virtual_account* CSV exports) were dropped, consistent with the
 * decision to defer bank/VA integration (Midtrans, mirroring BNI's H2H
 * structure) until that work is explicitly picked up. The UTS/UAS
 * attendance report (`uts.php`, from `presensimhsw`) was also dropped —
 * no attendance/Presensi module exists in this port.
 */
class LaporanKeuanganController extends Controller
{
    /**
     * @return array<string, array{title: string, group: string, filters: array<int, string>}>
     */
    private function registry(): array
    {
        return [
            'rekap-biaya' => ['title' => 'Rekap Biaya Mahasiswa (Biaya/Potongan/Bayar/Sisa)', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'pembayaran-per-periode' => ['title' => 'Pembayaran Mahasiswa per Periode Tanggal', 'group' => 'Tagihan & Pembayaran', 'filters' => ['daterange', 'prodi']],
            'pembayaran-registrasi' => ['title' => 'Pembayaran Registrasi Mahasiswa (Semester 1)', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'pembayaran-uang-kuliah' => ['title' => 'Pembayaran Uang Kuliah per Sesi', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'rekap-pembayaran-bulanan' => ['title' => 'Rekap Pembayaran per Tanggal & Akun', 'group' => 'Tagihan & Pembayaran', 'filters' => ['daterange']],
            'pembayaran-per-akun' => ['title' => 'Daftar Pembayaran per Akun (dengan Periode)', 'group' => 'Tagihan & Pembayaran', 'filters' => ['akun', 'daterange']],
            'daftar-mahasiswa-per-akun' => ['title' => 'Daftar Mahasiswa per Akun (tanpa Periode)', 'group' => 'Tagihan & Pembayaran', 'filters' => ['akun', 'tahun', 'prodi']],
            'mahasiswa-angsuran' => ['title' => 'Mahasiswa dengan Sisa Tagihan (Angsuran)', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'mahasiswa-beasiswa' => ['title' => 'Mahasiswa dengan Potongan/Beasiswa', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'bayar-cicilan' => ['title' => 'Daftar Pembayaran Cicilan PMB', 'group' => 'Tagihan & Pembayaran', 'filters' => ['tahun', 'prodi']],
            'pembayaran-detail-transaksi' => ['title' => 'Detail Transaksi Pembayaran per Akun', 'group' => 'Tagihan & Pembayaran', 'filters' => ['daterange']],
            'rekap-pembayaran-kategori' => ['title' => 'Rekap Pembayaran per Kategori Akun', 'group' => 'Tagihan & Pembayaran', 'filters' => ['daterange', 'ringkasan']],
        ];
    }

    public function index(): View
    {
        $groups = [];
        foreach ($this->registry() as $slug => $report) {
            $groups[$report['group']][$slug] = $report;
        }

        return view('laporan-keuangan.index', ['groups' => $groups]);
    }

    public function show(string $report, Request $request): View
    {
        $registry = $this->registry();
        abort_unless(isset($registry[$report]), 404);

        $method = 'build'.str_replace(' ', '', ucwords(str_replace('-', ' ', $report)));
        $result = $this->{$method}($request);

        return view('laporan-keuangan.show', [
            'title' => $registry[$report]['title'],
            'filters' => $registry[$report]['filters'],
            'columns' => $result['columns'],
            'rows' => $result['rows'],
            'summary' => $result['summary'] ?? null,
            'note' => $result['note'] ?? null,
            'tahunOptions' => DB::table('tahun')->distinct()->orderByDesc('TahunID')->pluck('TahunID', 'TahunID')->all(),
            'prodiOptions' => Prodi::orderBy('Nama')->pluck('Nama', 'ProdiID')->all(),
            'statusMhswOptions' => [],
            'akunOptions' => BipotNama::orderBy('Nama')->pluck('Nama', 'BIPOTNamaID')->all(),
        ]);
    }

    private function applyDateRange($query, Request $request, string $column = 'Tanggal'): void
    {
        if ($request->filled('tgl_mulai')) {
            $query->whereDate($column, '>=', $request->input('tgl_mulai'));
        }
        if ($request->filled('tgl_selesai')) {
            $query->whereDate($column, '<=', $request->input('tgl_selesai'));
        }
    }

    private function rupiah(int $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }

    // ---------------------------------------------------------------

    private function buildRekapBiaya(Request $request): array
    {
        $query = Khs::query()->select('ProdiID',
            DB::raw('sum(Biaya) as total_biaya'), DB::raw('sum(Potongan) as total_potongan'),
            DB::raw('sum(Bayar) as total_bayar'), DB::raw('sum(Tarik) as total_tarik'))
            ->groupBy('ProdiID');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }
        $prodiNama = Prodi::pluck('Nama', 'ProdiID');

        $rows = [];
        $grand = ['biaya' => 0, 'potongan' => 0, 'bayar' => 0, 'sisa' => 0];
        foreach ($query->get() as $r) {
            $sisa = (int) $r->total_biaya - (int) $r->total_potongan - (int) $r->total_bayar;
            $rows[] = [
                $prodiNama[$r->ProdiID] ?? $r->ProdiID, $this->rupiah((int) $r->total_biaya),
                $this->rupiah((int) $r->total_potongan), $this->rupiah((int) $r->total_bayar), $this->rupiah($sisa),
            ];
            $grand['biaya'] += (int) $r->total_biaya;
            $grand['potongan'] += (int) $r->total_potongan;
            $grand['bayar'] += (int) $r->total_bayar;
            $grand['sisa'] += $sisa;
        }

        return [
            'columns' => ['Prodi', 'Total Biaya', 'Total Potongan', 'Total Bayar', 'Sisa'],
            'rows' => $rows,
            'summary' => ['Grand Total', $this->rupiah($grand['biaya']), $this->rupiah($grand['potongan']), $this->rupiah($grand['bayar']), $this->rupiah($grand['sisa'])],
        ];
    }

    private function buildPembayaranPerPeriode(Request $request): array
    {
        $query = Pembayaran::query()->where('NA', 'N')->where('TrxID', 1)->with('mahasiswa.prodi');
        $this->applyDateRange($query, $request);
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $rows = $query->orderBy('Tanggal')->get()->map(fn ($p) => [
            $p->Tanggal->format('d-m-Y'), $p->MhswID, $p->mahasiswa->Nama ?? '-', $p->mahasiswa->prodi->Nama ?? '-', $this->rupiah((int) $p->Jumlah),
        ])->all();

        return ['columns' => ['Tanggal', 'NIM', 'Nama', 'Prodi', 'Jumlah'], 'rows' => $rows];
    }

    private function buildPembayaranRegistrasi(Request $request): array
    {
        $query = Khs::query()->where('Sesi', 1)->with(['mahasiswa', 'prodi']);
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }

        $rows = $query->get()->map(function ($k) {
            $sisa = (int) $k->Biaya - (int) $k->Potongan - (int) $k->Bayar;

            return [$k->MhswID, $k->mahasiswa->Nama ?? '-', $k->prodi->Nama ?? $k->ProdiID, $this->rupiah((int) $k->Bayar), $this->rupiah($sisa)];
        })->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Sudah Dibayar', 'Sisa'], 'rows' => $rows,
            'note' => 'Registrasi = tagihan semester 1 (Sesi=1) pada data KHS mahasiswa.'];
    }

    private function buildPembayaranUangKuliah(Request $request): array
    {
        $query = Tagihan::query()->where('NA', 'N')->where('TrxID', 1)->with(['mahasiswa.prodi']);
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $tagihan = $query->get();
        $sesiList = $tagihan->pluck('Sesi')->unique()->filter()->sort()->values()->all();

        $byMhsw = $tagihan->groupBy('MhswID');
        $rows = $byMhsw->map(function ($items, $mhswId) use ($sesiList) {
            $first = $items->first();
            $row = [$mhswId, $first->mahasiswa->Nama ?? '-', $first->mahasiswa->prodi->Nama ?? '-'];
            foreach ($sesiList as $sesi) {
                $total = $items->where('Sesi', $sesi)->sum(fn ($t) => (int) $t->Jumlah * (int) $t->Besar);
                $row[] = $this->rupiah((int) $total);
            }

            return $row;
        })->values()->all();

        $columns = array_merge(['NIM', 'Nama', 'Prodi'], array_map(fn ($s) => "Sesi {$s}", $sesiList));

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function buildRekapPembayaranBulanan(Request $request): array
    {
        $query = PembayaranDetail::query()->where('bayarmhsw2.NA', 'N')->where('bayarmhsw.NA', 'N')
            ->join('bayarmhsw', 'bayarmhsw.BayarMhswID', '=', 'bayarmhsw2.BayarMhswID')
            ->join('bipotnama', 'bipotnama.BIPOTNamaID', '=', 'bayarmhsw2.BIPOTNamaID')
            ->select(DB::raw('DATE(bayarmhsw.Tanggal) as tgl'), 'bipotnama.Nama as akun', DB::raw('sum(bayarmhsw2.Jumlah) as total'));
        $this->applyDateRange($query, $request, 'bayarmhsw.Tanggal');

        $data = $query->groupBy('tgl', 'bipotnama.Nama')->orderBy('tgl')->get();
        $akunList = $data->pluck('akun')->unique()->sort()->values()->all();
        $byTanggal = $data->groupBy('tgl');

        $rows = $byTanggal->map(function ($items, $tgl) use ($akunList) {
            $row = [\Illuminate\Support\Carbon::parse($tgl)->format('d-m-Y')];
            $total = 0;
            foreach ($akunList as $akun) {
                $jml = (int) $items->firstWhere('akun', $akun)?->total;
                $row[] = $this->rupiah($jml);
                $total += $jml;
            }
            $row[] = $this->rupiah($total);

            return $row;
        })->values()->all();

        $columns = array_merge(['Tanggal'], $akunList, ['Total']);

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function buildPembayaranPerAkun(Request $request): array
    {
        if (! $request->filled('akun_id')) {
            return ['columns' => ['Info'], 'rows' => [], 'note' => 'Pilih akun biaya pada filter di atas untuk menampilkan data.'];
        }

        $query = PembayaranDetail::query()->where('bayarmhsw2.NA', 'N')->where('bayarmhsw2.BIPOTNamaID', $request->input('akun_id'))
            ->join('bayarmhsw', 'bayarmhsw.BayarMhswID', '=', 'bayarmhsw2.BayarMhswID')
            ->where('bayarmhsw.NA', 'N')
            ->join('mhsw', 'mhsw.MhswID', '=', 'bayarmhsw.MhswID')
            ->select('bayarmhsw.Tanggal', 'mhsw.MhswID', 'mhsw.Nama', 'bayarmhsw2.Jumlah');
        $this->applyDateRange($query, $request, 'bayarmhsw.Tanggal');

        $rows = $query->orderBy('bayarmhsw.Tanggal')->get()->map(fn ($r) => [
            \Illuminate\Support\Carbon::parse($r->Tanggal)->format('d-m-Y'), $r->MhswID, $r->Nama, $this->rupiah((int) $r->Jumlah),
        ])->all();

        return ['columns' => ['Tanggal', 'NIM', 'Nama', 'Jumlah'], 'rows' => $rows];
    }

    private function buildDaftarMahasiswaPerAkun(Request $request): array
    {
        if (! $request->filled('akun_id')) {
            return ['columns' => ['Info'], 'rows' => [], 'note' => 'Pilih akun biaya pada filter di atas untuk menampilkan data.'];
        }

        $query = PembayaranDetail::query()->where('bayarmhsw2.NA', 'N')->where('bayarmhsw2.BIPOTNamaID', $request->input('akun_id'))
            ->join('bayarmhsw', 'bayarmhsw.BayarMhswID', '=', 'bayarmhsw2.BayarMhswID')
            ->where('bayarmhsw.NA', 'N')
            ->join('mhsw', 'mhsw.MhswID', '=', 'bayarmhsw.MhswID')
            ->select('mhsw.MhswID', 'mhsw.Nama', 'mhsw.ProdiID', DB::raw('sum(bayarmhsw2.Jumlah) as total'));
        if ($request->filled('tahun_id')) {
            $query->where('bayarmhsw.TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('mhsw.ProdiID', $request->input('prodi_id'));
        }
        $prodiNama = Prodi::pluck('Nama', 'ProdiID');

        $rows = $query->groupBy('mhsw.MhswID', 'mhsw.Nama', 'mhsw.ProdiID')->get()->map(fn ($r) => [
            $r->MhswID, $r->Nama, $prodiNama[$r->ProdiID] ?? $r->ProdiID, $this->rupiah((int) $r->total),
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Total Dibayar'], 'rows' => $rows];
    }

    private function buildMahasiswaAngsuran(Request $request): array
    {
        $query = Khs::query()->whereRaw('(Biaya - Potongan - Bayar) > 0')->with(['mahasiswa', 'prodi']);
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }

        $rows = $query->get()->map(fn ($k) => [
            $k->MhswID, $k->mahasiswa->Nama ?? '-', $k->prodi->Nama ?? $k->ProdiID,
            $this->rupiah((int) $k->Biaya - (int) $k->Potongan), $this->rupiah((int) $k->Bayar),
            $this->rupiah((int) $k->Biaya - (int) $k->Potongan - (int) $k->Bayar),
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Total Tagihan', 'Sudah Dibayar', 'Sisa'], 'rows' => $rows];
    }

    private function buildMahasiswaBeasiswa(Request $request): array
    {
        $query = Khs::query()->where('Potongan', '>', 0)->with(['mahasiswa', 'prodi']);
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }

        $rows = $query->get()->map(fn ($k) => [
            $k->MhswID, $k->mahasiswa->Nama ?? '-', $k->prodi->Nama ?? $k->ProdiID, $this->rupiah((int) $k->Potongan),
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Potongan/Beasiswa'], 'rows' => $rows];
    }

    private function buildBayarCicilan(Request $request): array
    {
        $query = Cicilan::query()->where('NA', 'N')->with(['mahasiswa.prodi']);
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $rows = $query->orderBy('MhswID')->orderBy('Urutan')->get()->map(fn ($c) => [
            $c->MhswID, $c->mahasiswa->Nama ?? '-', $c->mahasiswa->prodi->Nama ?? '-', $c->Judul,
            $this->rupiah((int) $c->Jumlah), $c->SudahDibayar === 'Y' ? 'Sudah Dibayar' : 'Belum Dibayar',
            optional($c->TanggalDibayar)->format('d-m-Y') ?? '-',
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Judul Cicilan', 'Jumlah', 'Status', 'Tgl Dibayar'], 'rows' => $rows];
    }

    private function buildPembayaranDetailTransaksi(Request $request): array
    {
        $query = PembayaranDetail::query()->where('bayarmhsw2.NA', 'N')
            ->join('bayarmhsw', 'bayarmhsw.BayarMhswID', '=', 'bayarmhsw2.BayarMhswID')
            ->where('bayarmhsw.NA', 'N')
            ->join('bipotnama', 'bipotnama.BIPOTNamaID', '=', 'bayarmhsw2.BIPOTNamaID')
            ->join('mhsw', 'mhsw.MhswID', '=', 'bayarmhsw.MhswID')
            ->select('bayarmhsw.Tanggal', 'bayarmhsw.BayarMhswID', 'mhsw.MhswID', 'mhsw.Nama', 'bipotnama.Nama as akun', 'bayarmhsw2.Jumlah');
        $this->applyDateRange($query, $request, 'bayarmhsw.Tanggal');

        $rows = $query->orderBy('bayarmhsw.Tanggal')->get()->map(fn ($r) => [
            \Illuminate\Support\Carbon::parse($r->Tanggal)->format('d-m-Y'), $r->BayarMhswID, $r->MhswID, $r->Nama, $r->akun, $this->rupiah((int) $r->Jumlah),
        ])->all();

        return ['columns' => ['Tanggal', 'No. Bayar', 'NIM', 'Nama', 'Akun', 'Jumlah'], 'rows' => $rows];
    }

    /**
     * Merges legacy's `lapkeu.bayarmhs.rekap.xls.php` (detail per akun) and
     * `.xls2.php` (summary-only totals) into one report with a "ringkasan"
     * toggle, and derives categories dynamically from the `bipotnama`
     * catalog instead of copying the legacy hardcoded BIPOTNamaID list.
     */
    private function buildRekapPembayaranKategori(Request $request): array
    {
        $ringkasan = $request->boolean('ringkasan');

        $query = PembayaranDetail::query()->where('bayarmhsw2.NA', 'N')
            ->join('bayarmhsw', 'bayarmhsw.BayarMhswID', '=', 'bayarmhsw2.BayarMhswID')
            ->where('bayarmhsw.NA', 'N')
            ->join('bipotnama', 'bipotnama.BIPOTNamaID', '=', 'bayarmhsw2.BIPOTNamaID');
        $this->applyDateRange($query, $request, 'bayarmhsw.Tanggal');

        if ($ringkasan) {
            $rows = $query->select('bipotnama.Nama as akun', DB::raw('sum(bayarmhsw2.Jumlah) as total'), DB::raw('count(*) as jml'))
                ->groupBy('bipotnama.Nama')->orderByDesc('total')->get()
                ->map(fn ($r) => [$r->akun, number_format($r->jml), $this->rupiah((int) $r->total)])->all();

            return ['columns' => ['Akun', 'Jumlah Transaksi', 'Total'], 'rows' => $rows];
        }

        $rows = $query->join('mhsw', 'mhsw.MhswID', '=', 'bayarmhsw.MhswID')
            ->select('bayarmhsw.Tanggal', 'mhsw.MhswID', 'mhsw.Nama', 'bipotnama.Nama as akun', 'bayarmhsw2.Jumlah')
            ->orderBy('bayarmhsw.Tanggal')->get()
            ->map(fn ($r) => [\Illuminate\Support\Carbon::parse($r->Tanggal)->format('d-m-Y'), $r->MhswID, $r->Nama, $r->akun, $this->rupiah((int) $r->Jumlah)])->all();

        return ['columns' => ['Tanggal', 'NIM', 'Nama', 'Akun', 'Jumlah'], 'rows' => $rows];
    }
}
