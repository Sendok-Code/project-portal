@extends('layouts.admin')

@section('title', 'Presensi - ' . ($krs->mataKuliah->Nama ?? $krs->Nama) . ' - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Presensi: ' . ($krs->mataKuliah->Nama ?? $krs->Nama))
@section('page-subtitle', $krs->MKKode . ' · ' . $krs->TahunID . ' · ' . $krs->Presensi . '% kehadiran')

@section('page-actions')
<a href="{{ route('krs.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Pertemuan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tipe</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($sesi as $s)
                    @php($status = $s->mahasiswa->first())
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $s->Pertemuan }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tanggal?->translatedFormat('d M Y') }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tipe }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($status)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $status->Nilai > 0 ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-error-container text-error border border-red-100' }}">{{ $status->jenisPresensi->Nama ?? '-' }}</span>
                            @else
                                <span class="font-body-sm text-body-sm text-on-surface-variant">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pertemuan presensi tercatat untuk kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
