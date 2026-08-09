@extends('layouts.admin')

@section('title', 'Dashboard Mahasiswa - SIAKAD')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Halo, ' . ($mhsw->Nama ?? $mhsw->MhswID))
@section('page-subtitle', ($mhsw->MhswID ?? '') . ' · ' . ($mhsw->prodi->Nama ?? '-') . ' · ' . ($mhsw->statusMhsw->Nama ?? '-'))

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-gutter">
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-blue-50 text-secondary p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">workspace_premium</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format((float) ($mhsw->IPK ?? 0), 2) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">IPK</p>
    </div>
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-purple-50 text-purple-700 p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">stacks</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format($mhsw->TotalSKS ?? 0) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Total SKS Lulus</p>
    </div>
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-amber-50 text-amber-700 p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">edit_calendar</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format($krsAktifCount) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Mata Kuliah KRS Aktif</p>
        <a href="{{ route('krs.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">Lihat KRS <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
    </div>
    <div class="bg-primary-container rounded-xl p-card-padding text-white elevation-1 relative overflow-hidden group">
        <div class="relative z-10">
            <span class="bg-white/10 text-white p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">account_balance_wallet</span></span>
            @if ($khsTerbaru)
                <div class="font-headline-lg text-headline-lg mt-3">Rp{{ number_format(max(0, $khsTerbaru->Biaya - $khsTerbaru->Bayar), 0, ',', '.') }}</div>
                <p class="font-body-sm text-body-sm text-on-primary-container mt-1">Sisa Tagihan Semester {{ $khsTerbaru->TahunID }}</p>
            @else
                <div class="font-headline-lg text-headline-lg mt-3">Rp0</div>
                <p class="font-body-sm text-body-sm text-on-primary-container mt-1">Belum ada tagihan semester berjalan</p>
            @endif
        </div>
        <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 group-hover:rotate-12 transition-transform duration-500">payments</span>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <div class="flex items-center gap-3 mb-4">
            <div class="bg-emerald-50 text-emerald-700 p-3 rounded-xl"><span class="material-symbols-outlined">volunteer_activism</span></div>
            <div>
                <h3 class="font-headline-sm text-headline-sm">Status KKN</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Kuliah Kerja Nyata</p>
            </div>
        </div>
        @if ($kknStatus)
            <div class="p-4 bg-surface-container-low rounded-lg space-y-1">
                <div class="font-label-md text-label-md">Lokasi: {{ $kknStatus->Nagari ?: '-' }}, {{ $kknStatus->Kabupaten ?: '-' }}</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant">DPL: {{ $kknStatus->DPL ?: '-' }}</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant">Tahun: {{ $kknStatus->TahunID }}</div>
            </div>
        @else
            <p class="font-body-sm text-body-sm text-on-surface-variant">Anda belum terdaftar KKN.</p>
            <a href="{{ route('kkn.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">Daftar KKN <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
        @endif
    </div>
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <div class="flex items-center gap-3 mb-4">
            <div class="bg-blue-50 text-secondary p-3 rounded-xl"><span class="material-symbols-outlined">school</span></div>
            <div>
                <h3 class="font-headline-sm text-headline-sm">Status Wisuda</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Pendaftaran kelulusan</p>
            </div>
        </div>
        @if ($wisudaStatus)
            <div class="p-4 bg-surface-container-low rounded-lg space-y-1">
                <div class="font-label-md text-label-md">{{ $wisudaStatus->wisuda->Nama ?? '-' }}</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant">Judul: {{ $wisudaStatus->Judul ?: '-' }}</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant">Status verifikasi: {{ $wisudaStatus->Valid === 'Y' ? 'Tervalidasi' : 'Menunggu validasi' }}</div>
            </div>
        @else
            <p class="font-body-sm text-body-sm text-on-surface-variant">Anda belum terdaftar wisuda.</p>
            <a href="{{ route('wisudawan.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">Lihat wisuda <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
        @endif
    </div>
</div>
@endsection
