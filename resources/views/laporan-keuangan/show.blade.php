@extends('layouts.admin')

@section('title', $title . ' - SIAKAD Admin')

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

@section('page-title', $title)
@section('page-subtitle', 'Laporan Keuangan')

@section('page-actions')
<a href="{{ route('laporan-keuangan.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
@if ($note)
    <div class="mb-gutter p-4 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 font-body-sm text-body-sm">{{ $note }}</div>
@endif

@include('laporan._filters', ['fields' => $filters])
@include('laporan._table', ['columns' => $columns, 'rows' => $rows, 'summary' => $summary ?? null])
@endsection
