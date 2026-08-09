@extends('layouts.admin')

@section('title', 'Dashboard Dosen - SIAKAD')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => true],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = $dosen->prodi->Nama ?? 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
@endphp

@section('page-title', 'Halo, ' . ($dosen->Nama ?? $dosen->Login))
@section('page-subtitle', ($dosen->NIDN ? 'NIDN ' . $dosen->NIDN . ' · ' : '') . ($dosen->prodi->Nama ?? '-'))

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter mb-gutter">
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-blue-50 text-secondary p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">menu_book</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format($jumlahKelas) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelas Diampu</p>
    </div>
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-purple-50 text-purple-700 p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">groups</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format($totalMahasiswa) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Total Mahasiswa Bimbingan Kelas</p>
    </div>
    <div class="bg-surface-bright rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <span class="bg-emerald-50 text-emerald-700 p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">volunteer_activism</span></span>
        <div class="font-headline-lg text-headline-lg text-on-surface mt-3">{{ number_format($nagariBimbingan) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Lokasi KKN Dibimbing (DPL)</p>
    </div>
</div>

<div class="bg-surface-bright rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-low">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Jadwal Mengajar Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jadwalTerbaru as $jadwal)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md text-on-surface">{{ $jadwal->mataKuliah->Nama ?? $jadwal->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $jadwal->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $jadwal->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $jadwal->SKS }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $jadwal->JumlahMhswKRS }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada jadwal mengajar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
