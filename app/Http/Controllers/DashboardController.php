<?php

namespace App\Http\Controllers;

use App\Models\Aplikan;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Khs;
use App\Models\Kkn;
use App\Models\KknNagari;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\PmbPeriod;
use App\Models\Tagihan;
use App\Models\Wisuda;
use App\Models\Wisudawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $periodeAktif = PmbPeriod::where('NA', 'N')->orderByDesc('Tahun')->orderByDesc('Urutan')->first();

        $stats = [
            'mahasiswa_aktif' => Mhsw::where('NA', 'N')->count(),
            'dosen_aktif' => Dosen::where('NA', 'N')->count(),
            'mata_kuliah' => MataKuliah::where('NA', 'N')->count(),
            'jadwal_aktif' => Jadwal::where('NA', 'N')->count(),
            'aplikan_periode_ini' => $periodeAktif
                ? Aplikan::where('PMBPeriodID', $periodeAktif->PMBPeriodID)->where('NA', 'N')->count()
                : 0,
            'tagihan_outstanding' => (int) Tagihan::where('NA', 'N')->where('TrxID', 1)
                ->whereRaw('Dibayar < (Jumlah * Besar)')
                ->selectRaw('SUM((Jumlah * Besar) - Dibayar) as total')
                ->value('total'),
            'wisuda_mendatang' => Wisuda::where('NA', 'N')->where('TglWisuda', '>=', now())->count(),
            'kkn_aktif' => Kkn::where('NA', 'N')->count(),
        ];

        $aplikanTerbaru = Aplikan::with(['prodi', 'statusAplikan'])
            ->where('NA', 'N')
            ->orderByDesc('TanggalBuat')
            ->limit(5)
            ->get();

        $wisudaMendatang = Wisuda::where('NA', 'N')
            ->where('TglWisuda', '>=', now())
            ->orderBy('TglWisuda')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact('stats', 'periodeAktif', 'aplikanTerbaru', 'wisudaMendatang'));
    }

    public function mahasiswa(): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        $mhsw->load(['prodi.fakultas', 'statusMhsw']);

        $khsTerbaru = Khs::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->orderByDesc('TahunID')->first();
        $krsAktifCount = Krs::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->where('TahunID', $mhsw->TahunID)->count();
        $kknStatus = Kkn::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->orderByDesc('KKN2ID')->first();
        $wisudaStatus = Wisudawan::where('MhswID', $mhsw->MhswID)->orderByDesc('WisudawanID')->first();

        return view('mahasiswa.dashboard', compact('mhsw', 'khsTerbaru', 'krsAktifCount', 'kknStatus', 'wisudaStatus'));
    }

    public function dosen(): View
    {
        $dosen = Auth::guard('dosen')->user();
        $dosen->load('prodi');

        $jumlahKelas = Jadwal::where('DosenID', $dosen->Login)->where('NA', 'N')->count();
        $totalMahasiswa = (int) Jadwal::where('DosenID', $dosen->Login)->where('NA', 'N')->sum('JumlahMhswKRS');
        $jadwalTerbaru = Jadwal::where('DosenID', $dosen->Login)
            ->where('NA', 'N')
            ->with('mataKuliah')
            ->orderByDesc('TahunID')
            ->limit(5)
            ->get();
        $nagariBimbingan = KknNagari::where('DosenID', $dosen->Login)->where('NA', 'N')->count();

        return view('dosen.dashboard', compact('dosen', 'jumlahKelas', 'totalMahasiswa', 'jadwalTerbaru', 'nagariBimbingan'));
    }
}
