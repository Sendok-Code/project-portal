@extends('layouts.admin')

@section('title', ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' - SIAKAD Admin')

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
    $hari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
@endphp

@section('page-title', $jadwal->mataKuliah->Nama ?? $jadwal->Nama)
@section('page-subtitle', $jadwal->TahunID . ' · ' . ($jadwal->dosen->Nama ?? 'Belum ditentukan'))

@section('page-actions')
<a href="{{ route('jadwal.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail Jadwal</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Hari</dt><dd class="font-body-md text-body-md">{{ $hari[$jadwal->HariID] ?? '-' }}, {{ $jadwal->JamMulai?->format('H:i') }}-{{ $jadwal->JamSelesai?->format('H:i') }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Ruang</dt><dd class="font-body-md text-body-md">{{ $jadwal->RuangID ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Prodi</dt><dd class="font-body-md text-body-md">{{ $jadwal->prodi->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">SKS</dt><dd class="font-body-md text-body-md">{{ $jadwal->SKS }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Kuota</dt><dd class="font-body-md text-body-md">{{ $jadwal->JumlahMhswKRS }} / {{ $jadwal->Kapasitas }}</dd></div>
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Mahasiswa Terdaftar</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM &amp; Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jadwal->krs as $krs)
                        <tr>
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $krs->mahasiswa->Nama ?? $krs->MhswID }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $krs->MhswID }}</div>
                            </td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $krs->GradeNilai ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mahasiswa yang mengambil kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
