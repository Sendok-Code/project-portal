@extends('layouts.admin')

@section('title', $prodi->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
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

@section('page-title', $prodi->Nama)
@section('page-subtitle', $prodi->ProdiID . ' · ' . ($prodi->fakultas->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('prodi.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Fakultas</dt><dd class="font-body-md text-body-md">{{ $prodi->fakultas->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jenjang</dt><dd class="font-body-md text-body-md">{{ $prodi->jenjang->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Gelar</dt><dd class="font-body-md text-body-md">{{ $prodi->Gelar ?: '-' }} {{ $prodi->GelarLengkap ? '('.$prodi->GelarLengkap.')' : '' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Akreditasi</dt><dd class="font-body-md text-body-md">{{ $prodi->Akreditasi ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Kaprodi</dt><dd class="font-body-md text-body-md">{{ $prodi->Pejabat ?: '-' }} {{ $prodi->Jabatan ? '('.$prodi->Jabatan.')' : '' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Telepon</dt><dd class="font-body-md text-body-md">{{ $prodi->Telepon ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $prodi->Email ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Total SKS / Batas Studi</dt><dd class="font-body-md text-body-md">{{ $prodi->TotalSKS ?: '-' }} SKS / {{ $prodi->BatasStudi ?: '-' }} semester</dd></div>
            @if ($prodi->Keterangan)
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Keterangan</dt><dd class="font-body-md text-body-md">{{ $prodi->Keterangan }}</dd></div>
            @endif
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Kurikulum & Konsentrasi</h3>
        </div>
        <div class="p-card-padding grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-2">Kurikulum ({{ $prodi->kurikulum->count() }})</h4>
                <ul class="space-y-1">
                    @forelse ($prodi->kurikulum as $k)
                        <li class="font-body-sm text-body-sm">{{ $k->Nama }}</li>
                    @empty
                        <li class="font-body-sm text-body-sm text-on-surface-variant">Belum ada kurikulum.</li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-2">Konsentrasi ({{ $prodi->konsentrasi->count() }})</h4>
                <ul class="space-y-1">
                    @forelse ($prodi->konsentrasi as $k)
                        <li class="font-body-sm text-body-sm">{{ $k->Nama }}</li>
                    @empty
                        <li class="font-body-sm text-body-sm text-on-surface-variant">Belum ada konsentrasi.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
