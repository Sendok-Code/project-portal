@extends('layouts.admin')

@section('title', 'KHS ' . $khs->TahunID . ' - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'KHS Tahun Akademik ' . $khs->TahunID)
@section('page-subtitle', 'IPS ' . number_format((float) $khs->IPS, 2) . ' · IP Kumulatif ' . number_format((float) $khs->IP, 2))

@section('page-actions')
<a href="{{ route('khs.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter mb-gutter">
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <p class="font-body-sm text-body-sm text-on-surface-variant">SKS Semester</p>
            <div class="text-2xl font-bold text-on-surface mt-1">{{ $khs->SKS }}</div>
        </div>
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <p class="font-body-sm text-body-sm text-on-surface-variant">IPS</p>
            <div class="text-2xl font-bold text-on-surface mt-1">{{ number_format((float) $khs->IPS, 2) }}</div>
        </div>
        <div class="bg-primary-container rounded-xl p-card-padding text-white elevation-1">
            <p class="font-body-sm text-body-sm text-on-primary-container">IP Kumulatif</p>
            <div class="text-2xl font-bold mt-1">{{ number_format((float) $khs->IP, 2) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Nilai Mata Kuliah</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai Angka</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Grade</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($khs->krs as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $k->mataKuliah->Nama ?? $k->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->dosen->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->SKS }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->Final === 'Y' ? $k->NilaiAkhir : '-' }}</td>
                            <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $k->Final === 'Y' ? $k->GradeNilai : '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($k->Final === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Final</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mata kuliah pada semester ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
