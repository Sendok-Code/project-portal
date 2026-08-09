@extends('layouts.admin')

@section('title', $kknNagari->Nama . ' - SIAKAD Admin')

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

@section('page-title', $kknNagari->Nama)
@section('page-subtitle', 'DPL: ' . ($kknNagari->dosen->Nama ?? 'Belum ditentukan'))

@section('page-actions')
<a href="{{ route('kknnagari.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Peserta KKN ({{ $kknNagari->peserta->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM & Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Nilai Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($kknNagari->peserta as $p)
                    <tr>
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $p->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $p->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $p->Status }}</td>
                        <td class="py-3 px-6 text-right font-body-md text-body-md">{{ $p->NilaiAkhir ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada peserta terdaftar di lokasi ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
