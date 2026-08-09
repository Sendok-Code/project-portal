@extends('layouts.admin')

@section('title', $mataKuliah->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => true],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', $mataKuliah->Nama)
@section('page-subtitle', $mataKuliah->MKKode . ' · ' . ($mataKuliah->prodi->Nama ?? '-') . ' · ' . $mataKuliah->SKS . ' SKS')

@section('page-actions')
<a href="{{ route('matakuliah.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Kurikulum</dt><dd class="font-body-md text-body-md">{{ $mataKuliah->kurikulum->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Sesi/Semester</dt><dd class="font-body-md text-body-md">{{ $mataKuliah->Sesi }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Sifat</dt><dd class="font-body-md text-body-md">{{ $mataKuliah->Wajib === 'Y' ? 'Wajib' : 'Pilihan' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Prasyarat</dt><dd class="font-body-md text-body-md">{{ $mataKuliah->Prasyarat ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Deskripsi</dt><dd class="font-body-md text-body-md">{{ $mataKuliah->Deskripsi ?: '-' }}</dd></div>
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Jadwal Kelas</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($mataKuliah->jadwal as $jadwal)
                        <tr>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $jadwal->TahunID }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $jadwal->dosen->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $jadwal->JumlahMhswKRS }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum pernah dijadwalkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
