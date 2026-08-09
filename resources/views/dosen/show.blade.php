@extends('layouts.admin')

@section('title', $dosen->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => true],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', $dosen->Nama)
@section('page-subtitle', ($dosen->NIDN ? 'NIDN ' . $dosen->NIDN . ' · ' : '') . ($dosen->prodi->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('dosen.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Biodata</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Login</dt><dd class="font-body-md text-body-md">{{ $dosen->Login }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $dosen->Email ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Handphone</dt><dd class="font-body-md text-body-md">{{ $dosen->Handphone ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tempat, Tanggal Lahir</dt><dd class="font-body-md text-body-md">{{ $dosen->TempatLahir ?: '-' }}, {{ optional($dosen->TanggalLahir)->translatedFormat('d M Y') ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Alamat</dt><dd class="font-body-md text-body-md">{{ $dosen->Alamat ?: '-' }}</dd></div>
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Kelas Diampu</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($dosen->jadwal as $jadwal)
                        <tr>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $jadwal->mataKuliah->Nama ?? $jadwal->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $jadwal->TahunID }}</td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $jadwal->SKS }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kelas diampu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
