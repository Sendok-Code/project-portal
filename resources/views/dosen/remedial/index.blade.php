@extends('layouts.admin')

@section('title', 'Kelas Remedial - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => true],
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

@section('page-title', 'Kelas Remedial')
@section('page-subtitle', number_format($jadwalRemedial->total()) . ' kelas remedial diampu')

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Peserta</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jadwalRemedial as $r)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $r->mataKuliah->Nama ?? $r->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $r->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->TahunID }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->peserta_count }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($r->Final === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Final</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('dosen.presensi-remedial.index', $r) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">checklist</span>
                                    Presensi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kelas remedial yang Anda ampu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jadwalRemedial->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwalRemedial->links() }}</div>
        @endif
    </div>
@endsection
