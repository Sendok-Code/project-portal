@extends('layouts.admin')

@section('title', 'Tagihan Saya - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Tagihan Saya')
@section('page-subtitle', 'Rincian tagihan dan status pembayaran per tahun akademik')

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun Akademik</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Total Tagihan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Sudah Dibayar</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Sisa</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($khs as $k)
                        @php($sisa = max(0, (float) $k->Biaya - (float) $k->Bayar))
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $k->TahunID }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format((float) $k->Biaya, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right font-body-sm text-body-sm text-on-surface-variant">Rp{{ number_format((float) $k->Bayar, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right font-label-md text-label-md">Rp{{ number_format($sisa, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($sisa <= 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lunas</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('tagihan-mhsw.show', $k->TahunID) }}" class="inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">
                                    Lihat Rincian <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
