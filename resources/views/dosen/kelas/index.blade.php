@extends('layouts.admin')

@section('title', 'Kelas Saya - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => true],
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

@section('page-title', 'Kelas Saya')
@section('page-subtitle', number_format($jadwal->total()) . ' kelas diampu')

@section('content')
    <form method="GET" action="{{ route('dosen.kelas.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun</label>
            <input type="text" name="TahunID" value="{{ request('TahunID') }}" placeholder="20261" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['TahunID']))
            <a href="{{ route('dosen.kelas.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status Nilai</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jadwal as $j)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $j->mataKuliah->Nama ?? $j->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->TahunID }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->JumlahMhswKRS }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($j->Final === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Final</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Final</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('dosen.presensi.index', $j) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container-low transition-all">
                                    <span class="material-symbols-outlined text-base">checklist</span>
                                    Presensi
                                </a>
                                <a href="{{ route('dosen.kelas.nilai', $j) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">edit_note</span>
                                    Input Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kelas yang diampu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jadwal->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwal->links() }}</div>
        @endif
    </div>
@endsection
