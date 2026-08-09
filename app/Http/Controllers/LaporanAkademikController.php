<?php

namespace App\Http\Controllers;

use App\Models\Aplikan;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\StatusMhsw;
use App\Models\Ta;
use App\Models\Wisudawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BAA-side reporting suite (mirrors legacy `baa/lapakd.*.php`). All reports
 * render as plain HTML tables rather than PDF/Excel binaries — consistent
 * with this port's standing decision to skip print/PDF generation. Reports
 * that depended on data never ported (attendance/Presensi) or on unreliable
 * legacy joins (stale hardcoded years, ionCube-encoded logic) were dropped;
 * see individual method docblocks for specifics.
 */
class LaporanAkademikController extends Controller
{
    /**
     * @return array<string, array{title: string, group: string, filters: array<int, string>}>
     */
    private function registry(): array
    {
        return [
            'rekap-angkatan' => ['title' => 'Rekap Jumlah Mahasiswa per Angkatan', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'rekap-agama' => ['title' => 'Rekap Mahasiswa Berdasarkan Agama', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'rekap-pendapatan-ortu' => ['title' => 'Rekap Mahasiswa Berdasarkan Pendapatan Orang Tua', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'rekap-nilai-un' => ['title' => 'Rekap Mahasiswa Berdasarkan Nilai Ujian Masuk', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-status' => ['title' => 'Daftar Mahasiswa per Status', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi', 'status_mhsw']],
            'daftar-krs' => ['title' => 'Daftar Mahasiswa Sudah/Belum KRS', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi', 'krs_status']],
            'daftar-agama' => ['title' => 'Daftar Mahasiswa per Agama', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-asal-sekolah' => ['title' => 'Daftar Mahasiswa per Asal Sekolah', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-propinsi' => ['title' => 'Daftar Mahasiswa per Propinsi Asal', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-dosen-pa' => ['title' => 'Daftar Mahasiswa per Dosen Penasehat Akademik', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-prodi' => ['title' => 'Daftar Mahasiswa per Program Studi', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],
            'daftar-angkatan' => ['title' => 'Daftar Mahasiswa per Angkatan', 'group' => 'Demografi & Status Mahasiswa', 'filters' => ['tahun', 'prodi']],

            'daftar-ip-semester' => ['title' => 'Daftar IP Semester Mahasiswa', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'rekap-ip-ipk' => ['title' => 'Rekap Rata-rata IP/IPK per Program Studi', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'rekap-ipk-wisudawan' => ['title' => 'Rekap IPK Wisudawan', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'rekap-status-akademik' => ['title' => 'Rekap Status Akademik (Aktif/Cuti/Lulus)', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'laporan-krs' => ['title' => 'Laporan KRS Mahasiswa', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'laporan-masa-studi' => ['title' => 'Laporan Masa Studi Lulusan', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'sks-ditempuh' => ['title' => 'Rekap SKS Ditempuh per Jenjang', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],
            'sks-selesai' => ['title' => 'Rekap SKS Diselesaikan per Jenjang', 'group' => 'Akademik & Nilai', 'filters' => ['tahun', 'prodi']],

            'profil-lulusan' => ['title' => 'Profil Lulusan per Tahun (AIPT)', 'group' => 'Institusi (AIPT)', 'filters' => ['prodi']],
            'rerata-masa-studi' => ['title' => 'Rerata Masa Studi Lulusan per Prodi', 'group' => 'Institusi (AIPT)', 'filters' => ['tahun', 'prodi']],
            'lulusan-per-ipk' => ['title' => 'Profil Lulusan per Rentang IPK', 'group' => 'Institusi (AIPT)', 'filters' => ['tahun', 'prodi']],
            'akreditasi-prodi' => ['title' => 'Data Akreditasi Program Studi', 'group' => 'Institusi (AIPT)', 'filters' => []],
            'lama-ta' => ['title' => 'Rerata Lama Proses Tugas Akhir/Skripsi', 'group' => 'Institusi (AIPT)', 'filters' => ['prodi']],
            'rekap-pembimbing-ta' => ['title' => 'Rekap Beban Pembimbing TA/Skripsi', 'group' => 'Institusi (AIPT)', 'filters' => ['prodi']],
            'laporan-spmb' => ['title' => 'Laporan Seleksi Mahasiswa Baru (Keketatan)', 'group' => 'Institusi (AIPT)', 'filters' => ['prodi']],
            'rekap-dosen-mengajar' => ['title' => 'Rekap Beban Mengajar Dosen', 'group' => 'Institusi (AIPT)', 'filters' => ['tahun', 'prodi']],
        ];
    }

    public function index(): View
    {
        $groups = [];
        foreach ($this->registry() as $slug => $report) {
            $groups[$report['group']][$slug] = $report;
        }

        return view('laporan-akademik.index', ['groups' => $groups]);
    }

    public function show(string $report, Request $request): View
    {
        $registry = $this->registry();
        abort_unless(isset($registry[$report]), 404);

        $method = 'build'.str_replace(' ', '', ucwords(str_replace('-', ' ', $report)));
        $result = $this->{$method}($request);

        return view('laporan-akademik.show', [
            'title' => $registry[$report]['title'],
            'filters' => $registry[$report]['filters'],
            'columns' => $result['columns'],
            'rows' => $result['rows'],
            'summary' => $result['summary'] ?? null,
            'note' => $result['note'] ?? null,
            'tahunOptions' => $this->tahunOptions(),
            'prodiOptions' => $this->prodiOptions(),
            'statusMhswOptions' => $this->statusMhswOptions(),
            'akunOptions' => [],
        ]);
    }

    private function tahunOptions(): array
    {
        return DB::table('tahun')->distinct()->orderByDesc('TahunID')->pluck('TahunID', 'TahunID')->all();
    }

    private function prodiOptions(): array
    {
        return Prodi::orderBy('Nama')->pluck('Nama', 'ProdiID')->all();
    }

    private function statusMhswOptions(): array
    {
        return StatusMhsw::orderBy('Nama')->pluck('Nama', 'StatusMhswID')->all();
    }

    private function latestTahunId(): ?string
    {
        return DB::table('tahun')->max('TahunID');
    }

    private function applyTahunProdi(Builder|\Illuminate\Database\Query\Builder $query, Request $request, string $tahunColumn = 'TahunID', string $prodiColumn = 'ProdiID'): void
    {
        if ($request->filled('tahun_id')) {
            $query->where($tahunColumn, $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where($prodiColumn, $request->input('prodi_id'));
        }
    }

    // ---------------------------------------------------------------
    // Demografi & Status Mahasiswa
    // ---------------------------------------------------------------

    private function buildRekapAngkatan(Request $request): array
    {
        $query = Mhsw::query()->select('TahunID', 'Kelamin', 'StatusMhswID', DB::raw('count(*) as jml'))
            ->groupBy('TahunID', 'Kelamin', 'StatusMhswID');
        $this->applyTahunProdi($query, $request);

        $statusNama = StatusMhsw::pluck('Nama', 'StatusMhswID');

        $rows = $query->orderByDesc('TahunID')->get()->map(fn ($r) => [
            $r->TahunID, $r->Kelamin === 'P' ? 'Perempuan' : 'Laki-laki', $statusNama[$r->StatusMhswID] ?? $r->StatusMhswID, number_format($r->jml),
        ])->all();

        return ['columns' => ['Angkatan', 'Jenis Kelamin', 'Status', 'Jumlah'], 'rows' => $rows];
    }

    private function buildRekapAgama(Request $request): array
    {
        $query = Mhsw::query()->select('Agama', DB::raw('count(*) as jml'))->groupBy('Agama');
        $this->applyTahunProdi($query, $request);
        $rows = $query->orderByDesc('jml')->get()->map(fn ($r) => [$r->Agama ?: '-', number_format($r->jml)])->all();

        return ['columns' => ['Agama', 'Jumlah'], 'rows' => $rows];
    }

    private function buildRekapPendapatanOrtu(Request $request): array
    {
        $query = Mhsw::query()->select('PenghasilanAyah', DB::raw('count(*) as jml'))->groupBy('PenghasilanAyah');
        $this->applyTahunProdi($query, $request);
        $rows = $query->orderByDesc('jml')->get()->map(fn ($r) => [$r->PenghasilanAyah ?: 'Tidak diisi', number_format($r->jml)])->all();

        return ['columns' => ['Pendapatan Ayah', 'Jumlah'], 'rows' => $rows];
    }

    /**
     * Legacy joined `pmb.NilaiUjianTotal` with two hardcoded stale years
     * (2014/2015) and an ionCube-encoded query I couldn't inspect. This
     * rebuilds the same intent — exam score bracket vs. enrolled cohort —
     * using the direct `aplikan.MhswID -> mhsw.MhswID` link and `aplikan.
     * NilaiUjian`, for whichever Tahun/Prodi the staff member selects.
     */
    private function buildRekapNilaiUn(Request $request): array
    {
        $query = Aplikan::query()->whereNotNull('aplikan.MhswID')->where('aplikan.MhswID', '!=', '')
            ->join('mhsw', 'mhsw.MhswID', '=', 'aplikan.MhswID')
            ->select('aplikan.NilaiUjian', 'mhsw.TahunID', 'mhsw.ProdiID');
        $this->applyTahunProdi($query, $request, 'mhsw.TahunID', 'mhsw.ProdiID');

        $brackets = [
            '≥ 80' => fn ($n) => $n >= 80,
            '70 – 79' => fn ($n) => $n >= 70 && $n < 80,
            '60 – 69' => fn ($n) => $n >= 60 && $n < 70,
            '< 60' => fn ($n) => $n < 60,
        ];

        $counts = array_fill_keys(array_keys($brackets), 0);
        foreach ($query->get() as $r) {
            $nilai = (float) $r->NilaiUjian;
            foreach ($brackets as $label => $test) {
                if ($test($nilai)) {
                    $counts[$label]++;
                    break;
                }
            }
        }

        $rows = array_map(fn ($label, $jml) => [$label, number_format($jml)], array_keys($counts), $counts);

        return ['columns' => ['Rentang Nilai Ujian Masuk', 'Jumlah Mahasiswa'], 'rows' => $rows,
            'note' => 'Dihitung dari mahasiswa yang tercatat berasal dari jalur PMB (aplikan) dan sudah terdaftar sebagai mahasiswa aktif/alumni.'];
    }

    private function buildDaftarStatus(Request $request): array
    {
        $query = Mhsw::query()->with('prodi');
        $this->applyTahunProdi($query, $request);
        if ($request->filled('status_mhsw_id')) {
            $query->where('StatusMhswID', $request->input('status_mhsw_id'));
        }
        $statusNama = StatusMhsw::pluck('Nama', 'StatusMhswID');

        $rows = $query->orderBy('Nama')->get()->map(fn ($m) => [
            $m->MhswID, $m->Nama, $m->prodi->Nama ?? $m->ProdiID, $m->TahunID, $statusNama[$m->StatusMhswID] ?? $m->StatusMhswID,
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Angkatan', 'Status'], 'rows' => $rows];
    }

    private function buildDaftarKrs(Request $request): array
    {
        $tahunId = $request->input('tahun_id') ?: $this->latestTahunId();
        $krsStatus = $request->input('krs_status', 'belum');

        $query = Khs::query()->where('TahunID', $tahunId)->with(['mahasiswa', 'prodi']);
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }
        $query->where('SKS', $krsStatus === 'sudah' ? '>' : '<=', 0);

        $rows = $query->get()->map(fn ($k) => [
            $k->MhswID, $k->mahasiswa->Nama ?? '-', $k->prodi->Nama ?? $k->ProdiID, $k->TahunID, number_format((int) $k->SKS),
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Tahun Akademik', 'SKS Diambil'], 'rows' => $rows,
            'note' => "Tahun akademik yang ditampilkan: {$tahunId} (pilih tahun lain lewat filter di atas)."];
    }

    private function buildDaftarAgama(Request $request): array
    {
        return $this->rosterGroupedBy($request, 'Agama', 'Agama');
    }

    private function buildDaftarAsalSekolah(Request $request): array
    {
        return $this->rosterGroupedBy($request, 'AsalSekolah', 'Asal Sekolah');
    }

    private function buildDaftarPropinsi(Request $request): array
    {
        return $this->rosterGroupedBy($request, 'PropinsiAsalID', 'Propinsi Asal');
    }

    private function buildDaftarDosenPa(Request $request): array
    {
        $query = Mhsw::query()->with('prodi')->orderBy('PenasehatAkademik')->orderBy('Nama');
        $this->applyTahunProdi($query, $request);

        $rows = $query->get()->map(fn ($m) => [
            $m->PenasehatAkademik ?: '(belum ditetapkan)', $m->MhswID, $m->Nama, $m->prodi->Nama ?? $m->ProdiID,
        ])->all();

        return ['columns' => ['Dosen PA', 'NIM', 'Nama Mahasiswa', 'Prodi'], 'rows' => $rows];
    }

    private function buildDaftarProdi(Request $request): array
    {
        $query = Mhsw::query()->with('prodi')->orderBy('ProdiID')->orderBy('Nama');
        $this->applyTahunProdi($query, $request);

        $rows = $query->get()->map(fn ($m) => [$m->prodi->Nama ?? $m->ProdiID, $m->MhswID, $m->Nama, $m->TahunID])->all();

        return ['columns' => ['Prodi', 'NIM', 'Nama', 'Angkatan'], 'rows' => $rows];
    }

    private function buildDaftarAngkatan(Request $request): array
    {
        $query = Mhsw::query()->with('prodi')->orderByDesc('TahunID')->orderBy('Nama');
        $this->applyTahunProdi($query, $request);

        $rows = $query->get()->map(fn ($m) => [$m->TahunID, $m->MhswID, $m->Nama, $m->prodi->Nama ?? $m->ProdiID])->all();

        return ['columns' => ['Angkatan', 'NIM', 'Nama', 'Prodi'], 'rows' => $rows];
    }

    private function rosterGroupedBy(Request $request, string $column, string $label): array
    {
        $query = Mhsw::query()->with('prodi')->orderBy($column)->orderBy('Nama');
        $this->applyTahunProdi($query, $request);

        $rows = $query->get()->map(fn ($m) => [$m->{$column} ?: '-', $m->MhswID, $m->Nama, $m->prodi->Nama ?? $m->ProdiID])->all();

        return ['columns' => [$label, 'NIM', 'Nama', 'Prodi'], 'rows' => $rows];
    }

    // ---------------------------------------------------------------
    // Akademik & Nilai
    // ---------------------------------------------------------------

    private function buildDaftarIpSemester(Request $request): array
    {
        $query = Khs::query()->with(['mahasiswa', 'prodi']);
        $this->applyTahunProdi($query, $request);

        $rows = $query->orderBy('MhswID')->get()->map(fn ($k) => [
            $k->MhswID, $k->mahasiswa->Nama ?? '-', $k->prodi->Nama ?? $k->ProdiID, number_format((int) $k->SKS),
            number_format((float) $k->IPS, 2), number_format((float) $k->IP, 2), number_format((int) $k->TotalSKS),
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'SKS Semester', 'IPS', 'IPK', 'Total SKS'], 'rows' => $rows];
    }

    private function buildRekapIpIpk(Request $request): array
    {
        $query = Mhsw::query()->select('ProdiID', DB::raw('avg(IPK) as rata_ipk'), DB::raw('count(*) as jml'))->groupBy('ProdiID');
        $this->applyTahunProdi($query, $request);
        $prodiNama = Prodi::pluck('Nama', 'ProdiID');

        $rows = $query->get()->map(fn ($r) => [
            $prodiNama[$r->ProdiID] ?? $r->ProdiID, number_format($r->jml), number_format((float) $r->rata_ipk, 2),
        ])->all();

        return ['columns' => ['Prodi', 'Jumlah Mahasiswa', 'Rata-rata IPK'], 'rows' => $rows];
    }

    private function buildRekapIpkWisudawan(Request $request): array
    {
        $query = Wisudawan::query()->select('WisudaID', DB::raw('avg(IPK) as rata_ipk'), DB::raw('count(*) as jml'))
            ->where('Valid', 'Y')->with('wisuda')->groupBy('WisudaID');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $rows = $query->get()->map(fn ($r) => [
            $r->wisuda->Nama ?? $r->WisudaID, number_format($r->jml), number_format((float) $r->rata_ipk, 2),
        ])->all();

        return ['columns' => ['Periode Wisuda', 'Jumlah Wisudawan', 'Rata-rata IPK'], 'rows' => $rows];
    }

    private function buildRekapStatusAkademik(Request $request): array
    {
        $query = Mhsw::query()->select('ProdiID', 'StatusMhswID', DB::raw('count(*) as jml'))->groupBy('ProdiID', 'StatusMhswID');
        $this->applyTahunProdi($query, $request);
        $prodiNama = Prodi::pluck('Nama', 'ProdiID');
        $statusNama = StatusMhsw::pluck('Nama', 'StatusMhswID');

        $rows = $query->orderBy('ProdiID')->get()->map(fn ($r) => [
            $prodiNama[$r->ProdiID] ?? $r->ProdiID, $statusNama[$r->StatusMhswID] ?? $r->StatusMhswID, number_format($r->jml),
        ])->all();

        return ['columns' => ['Prodi', 'Status', 'Jumlah'], 'rows' => $rows];
    }

    private function buildLaporanKrs(Request $request): array
    {
        $query = Krs::query()->where('NA', 'N')->with('mahasiswa');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $rows = $query->orderBy('MhswID')->get()->map(fn ($k) => [
            $k->MhswID, $k->mahasiswa->Nama ?? '-', $k->MKKode, $k->Nama, number_format((int) $k->SKS),
            $k->GradeNilai ?: '-', $k->NilaiAkhir !== null ? number_format((float) $k->NilaiAkhir, 1) : '-',
        ])->all();

        return ['columns' => ['NIM', 'Nama', 'Kode MK', 'Mata Kuliah', 'SKS', 'Grade', 'Nilai Akhir'], 'rows' => $rows];
    }

    private function buildLaporanMasaStudi(Request $request): array
    {
        $query = Wisudawan::query()->where('Valid', 'Y')->with('mahasiswa.prodi');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $rows = $query->get()->filter(fn ($w) => $w->TglMulai && $w->TglSelesai)->map(function ($w) {
            $bulan = $w->TglMulai->diffInMonths($w->TglSelesai);

            return [
                $w->MhswID, $w->mahasiswa->Nama ?? '-', $w->mahasiswa->prodi->Nama ?? '-',
                $w->TglMulai->format('d-m-Y'), $w->TglSelesai->format('d-m-Y'),
                number_format($bulan).' bulan',
            ];
        })->values()->all();

        return ['columns' => ['NIM', 'Nama', 'Prodi', 'Tgl Mulai', 'Tgl Selesai', 'Masa Studi'], 'rows' => $rows];
    }

    private function buildSksDitempuh(Request $request): array
    {
        return $this->sksPerJenjang($request, onlyLulus: false);
    }

    private function buildSksSelesai(Request $request): array
    {
        return $this->sksPerJenjang($request, onlyLulus: true);
    }

    private function sksPerJenjang(Request $request, bool $onlyLulus): array
    {
        $query = Krs::query()->where('krs.NA', 'N')
            ->join('mhsw', 'mhsw.MhswID', '=', 'krs.MhswID')
            ->join('prodi', 'prodi.ProdiID', '=', 'mhsw.ProdiID')
            ->join('jenjang', 'jenjang.JenjangID', '=', 'prodi.JenjangID')
            ->select('jenjang.Nama as jenjang_nama', DB::raw('sum(krs.SKS) as total_sks'), DB::raw('count(*) as jml_krs'))
            ->groupBy('jenjang.Nama');
        if ($onlyLulus) {
            $query->where('krs.BobotNilai', '>', 0);
        }
        if ($request->filled('tahun_id')) {
            $query->where('krs.TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->where('mhsw.ProdiID', $request->input('prodi_id'));
        }

        $rows = $query->get()->map(fn ($r) => [$r->jenjang_nama, number_format($r->jml_krs), number_format((int) $r->total_sks)])->all();

        return ['columns' => ['Jenjang', 'Jumlah Baris KRS', 'Total SKS'], 'rows' => $rows];
    }

    // ---------------------------------------------------------------
    // Institusi (AIPT)
    // ---------------------------------------------------------------

    /**
     * Simplified from legacy's async 9-year AJAX-built matrix: one
     * server-rendered table covering the last 5 wisuda years per prodi
     * (jumlah lulus, rata IPK, rata masa studi), no client-side pivoting.
     */
    private function buildProfilLulusan(Request $request): array
    {
        $query = Wisudawan::query()->where('Valid', 'Y')->with('mahasiswa.prodi')
            ->select('TahunID', DB::raw('count(*) as jml'), DB::raw('avg(IPK) as rata_ipk'));
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }
        $rows = $query->groupBy('TahunID')->orderByDesc('TahunID')->limit(5)->get()
            ->map(fn ($r) => [$r->TahunID, number_format($r->jml), number_format((float) $r->rata_ipk, 2)])->all();

        return ['columns' => ['Tahun Wisuda', 'Jumlah Lulusan', 'Rata-rata IPK'], 'rows' => $rows];
    }

    private function buildRerataMasaStudi(Request $request): array
    {
        $query = Wisudawan::query()->where('Valid', 'Y')->with('mahasiswa.prodi');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $byProdi = $query->get()->filter(fn ($w) => $w->TglMulai && $w->TglSelesai)
            ->groupBy(fn ($w) => $w->mahasiswa->prodi->Nama ?? $w->mahasiswa->ProdiID ?? '-');

        $rows = $byProdi->map(function ($group, $prodiNama) {
            $avgMonths = $group->avg(fn ($w) => $w->TglMulai->diffInMonths($w->TglSelesai));

            return [$prodiNama, number_format($group->count()), number_format($avgMonths / 12, 1).' tahun'];
        })->values()->all();

        return ['columns' => ['Prodi', 'Jumlah Lulusan', 'Rata-rata Masa Studi'], 'rows' => $rows];
    }

    private function buildLulusanPerIpk(Request $request): array
    {
        $query = Wisudawan::query()->where('Valid', 'Y')->with('mahasiswa.prodi');
        if ($request->filled('tahun_id')) {
            $query->where('TahunID', $request->input('tahun_id'));
        }
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $bands = ['< 2.75' => 0, '2.75 – 3.00' => 0, '3.01 – 3.50' => 0, '3.51 – 3.75' => 0, '3.76 – 4.00' => 0];
        $total = 0;
        foreach ($query->get() as $w) {
            $ipk = (float) $w->IPK;
            $total++;
            match (true) {
                $ipk < 2.75 => $bands['< 2.75']++,
                $ipk <= 3.00 => $bands['2.75 – 3.00']++,
                $ipk <= 3.50 => $bands['3.01 – 3.50']++,
                $ipk <= 3.75 => $bands['3.51 – 3.75']++,
                default => $bands['3.76 – 4.00']++,
            };
        }

        $rows = array_map(fn ($label, $jml) => [
            $label, number_format($jml), $total > 0 ? number_format($jml / $total * 100, 1).'%' : '0%',
        ], array_keys($bands), $bands);

        return ['columns' => ['Rentang IPK', 'Jumlah Lulusan', 'Persentase'], 'rows' => $rows];
    }

    private function buildAkreditasiProdi(Request $request): array
    {
        $rows = Prodi::orderBy('Nama')->get()->map(function ($p) {
            $berlakuSampai = $p->TglSKBAN ? \Illuminate\Support\Carbon::parse($p->TglSKBAN)->addYears(5) : null;
            $status = $berlakuSampai ? ($berlakuSampai->isPast() ? 'Kadaluarsa' : 'Aktif') : '-';

            return [
                $p->Nama, $p->Akreditasi ?: '-', $p->NoSKBAN ?: '-',
                $p->TglSKBAN ? \Illuminate\Support\Carbon::parse($p->TglSKBAN)->format('d-m-Y') : '-',
                $berlakuSampai?->format('d-m-Y') ?? '-', $status,
            ];
        })->all();

        return ['columns' => ['Prodi', 'Peringkat', 'No. SK BAN-PT', 'Tgl SK', 'Berlaku Sampai', 'Status'], 'rows' => $rows,
            'note' => 'Estimasi masa berlaku 5 tahun dari tanggal SK — verifikasi tanggal kadaluarsa resmi tetap pada SK BAN-PT masing-masing prodi.'];
    }

    private function buildLamaTa(Request $request): array
    {
        $query = Ta::query()->where('Lulus', 'Y')->with('mahasiswa.prodi');
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $byProdi = $query->get()->filter(fn ($t) => $t->TglMulai && $t->TglSelesai)
            ->groupBy(fn ($t) => $t->mahasiswa->prodi->Nama ?? $t->mahasiswa->ProdiID ?? '-');

        $rows = $byProdi->map(function ($group, $prodiNama) {
            $avgDays = $group->avg(fn ($t) => $t->TglMulai->diffInDays($t->TglSelesai));

            return [$prodiNama, number_format($group->count()), number_format($avgDays).' hari'];
        })->values()->all();

        return ['columns' => ['Prodi', 'Jumlah Selesai', 'Rata-rata Lama Proses'], 'rows' => $rows];
    }

    private function buildRekapPembimbingTa(Request $request): array
    {
        $query = Ta::query()->where('NA', 'N')->whereNotNull('Pembimbing')->where('Pembimbing', '!=', '')
            ->with('mahasiswa');
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('ProdiID', $request->input('prodi_id')));
        }

        $dosenNama = DB::table('dosen')->pluck('Nama', 'Login');

        $rows = $query->get()->groupBy('Pembimbing')->map(fn ($group, $login) => [
            $dosenNama[$login] ?? $login, number_format($group->count()),
            number_format($group->where('Lulus', 'Y')->count()),
        ])->sortByDesc(fn ($r) => (int) str_replace('.', '', $r[1]))->values()->all();

        return ['columns' => ['Dosen Pembimbing', 'Jumlah Bimbingan', 'Sudah Lulus'], 'rows' => $rows];
    }

    /**
     * "Diterima" is defined as an Aplikan row that resulted in an enrolled
     * Mhsw (MhswID set) — a more robust signal than guessing which
     * StatusAplikanID value means "accepted" across data entered over years.
     */
    private function buildLaporanSpmb(Request $request): array
    {
        $query = Aplikan::query()->select('PMBPeriodID', DB::raw('count(*) as pendaftar'), DB::raw("sum(case when MhswID is not null and MhswID != '' then 1 else 0 end) as diterima"))
            ->with('pmbPeriod')->groupBy('PMBPeriodID');
        if ($request->filled('prodi_id')) {
            $query->where('ProdiID', $request->input('prodi_id'));
        }

        $rows = $query->get()->map(function ($r) {
            $keketatan = $r->pendaftar > 0 ? round($r->diterima / $r->pendaftar * 100, 1) : 0;

            return [$r->pmbPeriod->Nama ?? $r->PMBPeriodID, number_format($r->pendaftar), number_format($r->diterima), $keketatan.'%'];
        })->all();

        return ['columns' => ['Periode PMB', 'Jumlah Pendaftar', 'Jumlah Diterima', 'Keketatan'], 'rows' => $rows];
    }

    private function buildRekapDosenMengajar(Request $request): array
    {
        $query = DB::table('jadwal')->where('jadwal.NA', 'N')
            ->join('dosen', 'dosen.Login', '=', 'jadwal.DosenID')
            ->select('jadwal.DosenID', 'dosen.Nama as dosen_nama', DB::raw('count(*) as jml_kelas'), DB::raw('sum(jadwal.SKS) as total_sks'));
        $this->applyTahunProdi($query, $request, 'jadwal.TahunID', 'jadwal.ProdiID');

        $rows = $query->groupBy('jadwal.DosenID', 'dosen.Nama')->orderByDesc('jml_kelas')->get()
            ->map(fn ($r) => [$r->dosen_nama ?: $r->DosenID, number_format($r->jml_kelas), number_format((int) $r->total_sks)])->all();

        return ['columns' => ['Dosen', 'Jumlah Kelas Diajar', 'Total SKS'], 'rows' => $rows];
    }
}
