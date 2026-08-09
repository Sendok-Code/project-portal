@extends('layouts.admin')

@section('title', $mhsw->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => true],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', $mhsw->Nama)
@section('page-subtitle', $mhsw->MhswID . ' · ' . ($mhsw->prodi->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('transkrip.show', $mhsw) }}" target="_blank" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
    <span class="material-symbols-outlined text-lg">description</span>
    Cetak Transkrip
</a>
<a href="{{ route('mahasiswa.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="lg:col-span-2 bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Biodata</h3>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">NIM</dt><dd class="font-body-md text-body-md">{{ $mhsw->MhswID }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Login</dt><dd class="font-body-md text-body-md">{{ $mhsw->Login }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program Studi</dt><dd class="font-body-md text-body-md">{{ $mhsw->prodi->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Fakultas</dt><dd class="font-body-md text-body-md">{{ $mhsw->prodi->fakultas->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program</dt><dd class="font-body-md text-body-md">{{ $mhsw->program->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Angkatan</dt><dd class="font-body-md text-body-md">{{ $mhsw->TahunID ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status Mahasiswa</dt><dd class="font-body-md text-body-md">{{ $mhsw->statusMhsw->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status Awal</dt><dd class="font-body-md text-body-md">{{ $mhsw->statusAwal->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jenis Kelamin</dt><dd class="font-body-md text-body-md">{{ $mhsw->Kelamin === 'L' ? 'Laki-laki' : ($mhsw->Kelamin === 'P' ? 'Perempuan' : '-') }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tempat, Tanggal Lahir</dt><dd class="font-body-md text-body-md">{{ $mhsw->TempatLahir ?: '-' }}, {{ optional($mhsw->TanggalLahir)->translatedFormat('d M Y') ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Agama</dt><dd class="font-body-md text-body-md">{{ $mhsw->agama->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Kelas</dt><dd class="font-body-md text-body-md">{{ $mhsw->kelas->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Konsentrasi</dt><dd class="font-body-md text-body-md">{{ $mhsw->konsentrasi->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $mhsw->Email ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Handphone</dt><dd class="font-body-md text-body-md">{{ $mhsw->Handphone ?: '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="font-label-sm text-label-sm text-on-surface-variant">Alamat</dt><dd class="font-body-md text-body-md">{{ $mhsw->Alamat ?: '-' }}</dd></div>
        </dl>
    </div>
    <div class="space-y-gutter">
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Akademik</h3>
            <dl class="space-y-3">
                <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">IPK</dt><dd class="font-label-md text-label-md">{{ number_format((float) $mhsw->IPK, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Total SKS</dt><dd class="font-label-md text-label-md">{{ $mhsw->TotalSKS }}</dd></div>
                <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Tanggal Masuk</dt><dd class="font-label-md text-label-md">{{ optional($mhsw->TanggalMasuk)->translatedFormat('d M Y') ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection
