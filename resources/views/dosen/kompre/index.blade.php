@extends('layouts.admin')

@section('title', 'Jadwal Ujian Komprehensif - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
        ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => true],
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

@section('page-title', 'Jadwal Ujian Komprehensif')
@section('page-subtitle', 'Ujian yang Anda tugaskan sebagai penguji')

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mahasiswa</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Uji</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Ruang</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($kompre as $k)
                    @forelse ($k->komponen as $komponen)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $k->mahasiswa->Nama ?? $k->MhswID }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MhswID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $komponen->mataUji->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $komponen->Tanggal?->translatedFormat('d M Y') ?? $k->TanggalUjian?->translatedFormat('d M Y') ?? '-' }}
                                {{ $komponen->JamMulai ?? $k->JamMulai }}
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $komponen->RuangID ?: $k->RuangID ?: '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($k->Final === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $k->Lulus === 'Y' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-error-container text-error border border-red-100' }}">{{ $k->Lulus === 'Y' ? 'Lulus' : 'Tidak Lulus' }}</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Dinilai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $k->mahasiswa->Nama ?? $k->MhswID }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MhswID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">Koordinator</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->TanggalUjian?->translatedFormat('d M Y') }} {{ $k->JamMulai }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->RuangID ?: '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $k->Final === 'Y' ? ($k->Lulus === 'Y' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-error-container text-error border border-red-100') : 'bg-yellow-50 text-yellow-700 border border-yellow-100' }}">
                                    {{ $k->Final === 'Y' ? ($k->Lulus === 'Y' ? 'Lulus' : 'Tidak Lulus') : 'Belum Dinilai' }}
                                </span>
                            </td>
                        </tr>
                    @endforelse
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada penugasan ujian komprehensif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
