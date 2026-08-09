@extends('layouts.admin')

@section('title', 'Laporan Keuangan - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => true],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Laporan Keuangan')
@section('page-subtitle', 'Rekap dan daftar data pembayaran untuk BAK/Keuangan')

@section('content')
@foreach ($groups as $groupName => $items)
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">{{ $groupName }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($items as $slug => $report)
                <a href="{{ route('laporan-keuangan.show', $slug) }}" class="flex items-center gap-3 p-4 rounded-lg border border-outline-variant hover:bg-surface-container-low hover:border-secondary transition-colors">
                    <span class="material-symbols-outlined text-secondary">payments</span>
                    <span class="font-label-md text-label-md text-on-surface">{{ $report['title'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endforeach
@endsection
