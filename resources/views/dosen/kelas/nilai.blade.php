@extends('layouts.admin')

@section('title', 'Input Nilai - ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => true],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
    $totalBobot = (float) $jadwal->Tugas1 + (float) $jadwal->Presensi + (float) $jadwal->UTS + (float) $jadwal->UAS;
@endphp

@php
    $isLocked = function ($k) use ($jadwal, $bypassPresensi, $countPresensi) {
        $countMangkir = $countPresensi - (int) $k->_Presensi;

        return $countMangkir > 4 && $jadwal->ProgramID === 'R' && ! $bypassPresensi;
    };
@endphp

@section('page-title', 'Input Nilai: ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama))
@section('page-subtitle', $jadwal->MKKode . ' · ' . $jadwal->TahunID . ' · ' . $krs->count() . ' mahasiswa')

@section('page-actions')
<a href="{{ route('dosen.presensi.index', $jadwal) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">checklist</span>
    Kelola Presensi
</a>
<a href="{{ route('dosen.kelas.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap items-center gap-x-6 gap-y-2">
        <span class="font-label-sm text-label-sm text-on-surface-variant">Bobot Penilaian:</span>
        <span class="font-body-sm text-body-sm">Tugas {{ $jadwal->Tugas1 }}%</span>
        <span class="font-body-sm text-body-sm">Presensi {{ $jadwal->Presensi }}%</span>
        <span class="font-body-sm text-body-sm">UTS {{ $jadwal->UTS }}%</span>
        <span class="font-body-sm text-body-sm">UAS {{ $jadwal->UAS }}%</span>
        <span class="font-label-sm text-label-sm {{ $totalBobot == 100 ? 'text-on-surface-variant' : 'text-error' }}">Total {{ $totalBobot }}%{{ $totalBobot != 100 ? ' (harus 100%, atur di menu Jadwal Kelas)' : '' }}</span>
        @if ($jadwal->Final === 'Y')
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Nilai sudah difinalisasi</span>
        @endif
    </div>

    @if ($countPresensi === 0)
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 text-yellow-800 p-4 mb-gutter font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-lg align-middle">info</span>
            Belum ada pertemuan presensi tercatat untuk kelas ini — skor Presensi mahasiswa masih 0%. Isi presensi lewat tombol "Kelola Presensi" di atas.
        </div>
    @endif

    <form method="POST" action="{{ route('dosen.kelas.nilai.update', $jadwal) }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM & Nama</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Tugas</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Presensi</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">UTS</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">UAS</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Nilai Akhir</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-20">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($krs as $k)
                            @php($locked = $isLocked($k))
                            <tr class="{{ $locked ? 'bg-error-container/40' : '' }}">
                                <td class="py-2 px-6">
                                    <div class="font-label-md text-label-md {{ $locked ? 'line-through text-error' : '' }}">{{ $k->mahasiswa->Nama ?? '-' }}</div>
                                    <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MhswID }}</div>
                                    @if ($locked)
                                        <div class="font-body-sm text-body-sm text-error mt-0.5">Melebihi batas ketidakhadiran</div>
                                    @endif
                                </td>
                                @foreach (['Tugas1', 'UTS', 'UAS'] as $field)
                                    <td class="py-2 px-2">
                                        <input type="number" min="0" max="100" step="0.01"
                                            name="scores[{{ $k->KRSID }}][{{ $field }}]"
                                            value="{{ old("scores.$k->KRSID.$field", $k->$field) }}"
                                            {{ $jadwal->Final === 'Y' || $locked ? 'disabled' : '' }}
                                            class="w-full px-2 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm text-center disabled:bg-surface-container-low disabled:text-on-surface-variant">
                                    </td>
                                    @if ($field === 'Tugas1')
                                        <td class="py-2 px-2 text-center font-body-sm text-body-sm text-on-surface-variant">
                                            {{ $k->Presensi }}%
                                            <div class="font-label-sm text-label-sm">{{ (int) $k->_Presensi }}/{{ $countPresensi }} hadir</div>
                                        </td>
                                    @endif
                                @endforeach
                                <td class="py-2 px-4 text-center font-label-md text-label-md">{{ $k->NilaiAkhir ?: '-' }}</td>
                                <td class="py-2 px-4 text-center font-label-md text-label-md">{{ $k->GradeNilai !== '-' ? $k->GradeNilai : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mahasiswa yang KRS di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($krs->isNotEmpty() && $jadwal->Final !== 'Y')
            <div class="flex justify-end gap-3 mt-gutter">
                <button type="submit" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Simpan Sementara</button>
                <button type="submit" name="finalisasi" value="1" onclick="return confirm('Setelah difinalisasi, nilai tidak bisa diubah lagi. Lanjutkan?');" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan &amp; Finalisasi</button>
            </div>
        @endif
    </form>
@endsection
