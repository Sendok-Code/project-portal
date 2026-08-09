@extends('layouts.admin')

@section('title', 'Kelas Remedial - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kelas Remedial')
@section('page-subtitle', 'Status pendaftaran dan nilai perbaikan Anda')

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kehadiran</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($krsRemedial as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $r->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $r->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->Presensi }}%</td>
                        <td class="py-3 px-6 text-center">
                            @if ($r->Final === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Selesai</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $r->Final === 'Y' ? $r->GradeNilai : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Anda tidak terdaftar di kelas remedial manapun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
