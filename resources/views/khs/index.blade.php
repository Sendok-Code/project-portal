@extends('layouts.admin')

@section('title', 'KHS - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kartu Hasil Studi (KHS)')
@section('page-subtitle', 'IPK ' . number_format((float) $ipk, 2) . ' · ' . number_format($totalSks) . ' SKS lulus')

@section('page-actions')
<a href="{{ route('transkrip.own') }}" target="_blank" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
    <span class="material-symbols-outlined text-lg">description</span>
    Cetak Transkrip
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun Akademik</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jumlah MK</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS Semester</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">IPS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">IP Kumulatif</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($khs as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $k->TahunID }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->JumlahMK }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->SKS }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ number_format((float) $k->IPS, 2) }}</td>
                            <td class="py-3 px-6 text-center font-label-md text-label-md">{{ number_format((float) $k->IP, 2) }}</td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('khs.show', $k) }}" class="inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">
                                    Lihat Detail <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat KHS.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
