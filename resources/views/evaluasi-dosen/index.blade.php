@extends('layouts.admin')

@section('title', 'Evaluasi Dosen - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Evaluasi Kinerja Dosen')
@section('page-subtitle', 'Evaluasi proses pembelajaran untuk setiap matakuliah yang Anda ambil semester ini')

@section('content')
@if (! $periode)
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant text-center">
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada periode evaluasi dosen yang aktif saat ini.</p>
    </div>
@else
    <div class="rounded-xl border border-blue-200 bg-blue-50 text-blue-800 p-4 mb-gutter font-body-sm text-body-sm">
        <p class="font-label-md text-label-md mb-2">Petunjuk Pengisian</p>
        <ul class="list-disc list-inside space-y-1">
            <li>Berikan penilaian se-objektif mungkin karena jawaban Anda berkontribusi pada perbaikan pembelajaran.</li>
            <li>Kerahasiaan data Anda terjamin — setiap penilaian tidak mencantumkan identitas penilai kepada dosen.</li>
            <li>Evaluasi dilakukan untuk masing-masing matakuliah yang Anda ambil semester ini.</li>
        </ul>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Matakuliah Belum Dievaluasi ({{ $belumEvaluasi->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($belumEvaluasi as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $k->mataKuliah->Nama ?? $k->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->dosen->Nama ?? 'Belum ditentukan' }}</td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('evaluasi-dosen.create', $k) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">rate_review</span>
                                    Evaluasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Semua matakuliah semester ini sudah Anda evaluasi. Terima kasih!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
