@extends('layouts.admin')

@section('title', $pmbPeriod->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => true],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', $pmbPeriod->Nama)
@section('page-subtitle', $pmbPeriod->PMBPeriodID . ' · ' . $pmbPeriod->pmb_count . ' kandidat')

@section('page-actions')
<a href="{{ route('pmbperiod.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Jadwal Periode</h3>
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pendaftaran</dt><dd class="font-body-md text-body-md">{{ optional($pmbPeriod->TglMulai)->translatedFormat('d M Y') ?? '-' }} – {{ optional($pmbPeriod->TglSelesai)->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Ujian</dt><dd class="font-body-md text-body-md">{{ optional($pmbPeriod->UjianMulai)->translatedFormat('d M Y') ?? '-' }} – {{ optional($pmbPeriod->UjianSelesai)->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembayaran</dt><dd class="font-body-md text-body-md">{{ optional($pmbPeriod->BayarMulai)->translatedFormat('d M Y') ?? '-' }} – {{ optional($pmbPeriod->BayarSelesai)->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Mulai Kuliah</dt><dd class="font-body-md text-body-md">{{ optional($pmbPeriod->TglMulaiKuliah)->translatedFormat('d M Y') ?? '-' }}</dd></div>
    </dl>
    <div class="mt-6">
        <a href="{{ route('aplikan.index', ['PMBPeriodID' => $pmbPeriod->PMBPeriodID]) }}" class="text-secondary font-label-md text-label-md hover:underline inline-flex items-center gap-1">
            Lihat pendaftar periode ini <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
    </div>
</div>
@endsection
