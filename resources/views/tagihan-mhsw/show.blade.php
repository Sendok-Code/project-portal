@extends('layouts.admin')

@section('title', 'Tagihan ' . $tahunId . ' - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Tagihan Tahun Akademik ' . $tahunId)
@section('page-subtitle', 'Rincian komponen biaya dan status pembayaran')

@section('page-actions')
<a href="{{ route('tagihan-mhsw.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
@if ($khs)
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter mb-gutter">
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <p class="font-body-sm text-body-sm text-on-surface-variant">Total Tagihan</p>
            <div class="text-2xl font-bold text-on-surface mt-1">Rp{{ number_format((float) $khs->Biaya, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <p class="font-body-sm text-body-sm text-on-surface-variant">Sudah Dibayar</p>
            <div class="text-2xl font-bold text-green-700 mt-1">Rp{{ number_format((float) $khs->Bayar, 0, ',', '.') }}</div>
        </div>
        <div class="bg-primary-container rounded-xl p-card-padding text-white elevation-1">
            <p class="font-body-sm text-body-sm text-on-primary-container">Sisa Tagihan</p>
            <div class="text-2xl font-bold mt-1">Rp{{ number_format(max(0, (float) $khs->Biaya - (float) $khs->Bayar), 0, ',', '.') }}</div>
        </div>
    </div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Rincian Komponen Biaya</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Komponen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah Tagihan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Dibayar</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Sisa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($tagihan as $t)
                    <tr>
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $t->bipotNama->Nama ?? '-' }}</div>
                            @if ($t->TrxID == -1)
                                <span class="text-xs text-green-700">(Potongan)</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($t->Jumlah * $t->Besar, 0, ',', '.') }}</td>
                        <td class="py-3 px-6 text-right font-body-sm text-body-sm text-on-surface-variant">Rp{{ number_format($t->Dibayar, 0, ',', '.') }}</td>
                        <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($t->sisa, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada tagihan untuk tahun akademik ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($cicilan->isNotEmpty())
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Jadwal Cicilan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Periode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($cicilan as $c)
                        <tr>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $c->Urutan }}. {{ $c->Judul }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $c->DariTanggal->format('d M Y') }} &ndash; {{ $c->SampaiTanggal->format('d M Y') }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($c->Jumlah, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($c->SudahDibayar === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lunas</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
