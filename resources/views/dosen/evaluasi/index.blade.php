@extends('layouts.admin')

@section('title', 'Hasil Evaluasi Dosen - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => true],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
@endphp

@section('page-title', 'Hasil Evaluasi Dosen (EDOM)')
@section('page-subtitle', 'Rata-rata skor evaluasi dari mahasiswa, per kelas yang Anda ampu')

@section('content')
    <form method="GET" action="{{ route('dosen.evaluasi-hasil.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun</label>
            <input type="text" name="TahunID" value="{{ $tahunId }}" placeholder="20261" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if ($tahunId)
            <a href="{{ route('dosen.evaluasi-hasil.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    @if ($rekap->isEmpty())
        <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 font-body-sm text-body-sm text-on-surface-variant text-center">
            Belum ada hasil evaluasi untuk kelas yang Anda ampu.
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter">
        @foreach ($rekap as $r)
            <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
                <div class="font-label-md text-label-md">{{ $r->jadwal->mataKuliah->Nama ?? $r->jadwal->Nama ?? '-' }}</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant mb-3">{{ $r->jadwal->MKKode ?? '-' }} · {{ $r->jadwal->TahunID ?? '-' }}</div>
                <div class="font-headline-lg text-headline-lg text-on-surface">{{ $r->rataRata ?? '-' }}</div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Skor rata-rata per mahasiswa · {{ $r->nMhsw }} responden</p>
            </div>
        @endforeach
    </div>
@endsection
