@extends('layouts.admin')

@section('title', 'Presensi Pertemuan ' . $presensi->Pertemuan . ' - ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' - SIAKAD Dosen')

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
@endphp

@section('page-title', 'Presensi Pertemuan ' . $presensi->Pertemuan)
@section('page-subtitle', ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' · ' . $presensi->Tanggal?->translatedFormat('d M Y') . ' · ' . $roster->count() . ' mahasiswa')

@section('page-actions')
<a href="{{ route('dosen.presensi.index', $jadwal) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('dosen.presensi.update', [$jadwal, $presensi]) }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap items-center gap-3">
            <span class="font-label-sm text-label-sm text-on-surface-variant">Set semua ke:</span>
            <select id="set-all" class="px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                <option value="">— pilih status —</option>
                @foreach ($jenisPresensi as $jp)
                    <option value="{{ $jp->JenisPresensiID }}">{{ $jp->Nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM &amp; Nama</th>
                            <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-48">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($roster as $row)
                            <tr>
                                <td class="py-2 px-6">
                                    <div class="font-label-md text-label-md">{{ $row->mahasiswa->Nama ?? '-' }}</div>
                                    <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $row->MhswID }}</div>
                                </td>
                                <td class="py-2 px-4">
                                    <select name="status[{{ $row->PresensiMhswID }}]" class="presensi-status w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                                        @foreach ($jenisPresensi as $jp)
                                            <option value="{{ $jp->JenisPresensiID }}" {{ $row->JenisPresensiID === $jp->JenisPresensiID ? 'selected' : '' }}>{{ $jp->Nama }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mahasiswa yang KRS di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($roster->isNotEmpty())
            <div class="flex justify-end mt-gutter">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Presensi</button>
            </div>
        @endif
    </form>

    <script>
        document.getElementById('set-all').addEventListener('change', function (e) {
            if (!e.target.value) return;
            document.querySelectorAll('.presensi-status').forEach(function (select) {
                select.value = e.target.value;
            });
        });
    </script>
@endsection
