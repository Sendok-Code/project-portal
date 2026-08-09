@extends('layouts.admin')

@section('title', 'Bimbingan TA/Skripsi - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => true],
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

@section('page-title', 'Mahasiswa Bimbingan TA/Skripsi')
@section('page-subtitle', $ta->count() . ' mahasiswa bimbingan')

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Peran Saya</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Bimbingan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($ta as $t)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $t->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $t->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ \Illuminate\Support\Str::limit($t->Judul, 60) }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $t->peranSaya }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $t->bimbingan_count }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($t->Lulus === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus</span>
                            @elseif ((int) $t->Status === 1)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Berjalan</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Persetujuan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('dosen.ta.show', $t) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">{{ str_starts_with($t->peranSaya, 'Pembimbing') ? 'history_edu' : 'visibility' }}</span>
                                {{ str_starts_with($t->peranSaya, 'Pembimbing') ? 'Bimbingan' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mahasiswa bimbingan TA/Skripsi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
