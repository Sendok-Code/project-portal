@extends('layouts.admin')

@section('title', 'Penasehat Akademik - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => true],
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

@section('page-title', 'Mahasiswa Bimbingan (PA)')
@section('page-subtitle', $advisees->count() . ' mahasiswa · Tahun Akademik ' . $tahunId)

@section('content')
    <form method="GET" action="{{ route('dosen.pa.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun</label>
            <input type="text" name="TahunID" value="{{ $tahunId }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari (NIM / Nama)</label>
            <input type="text" name="q" value="{{ $q }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if ($q !== '')
            <a href="{{ route('dosen.pa.index', ['TahunID' => $tahunId]) }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    @if ($q === '')
        <p class="font-body-sm text-body-sm text-on-surface-variant mb-gutter">Menampilkan mahasiswa yang sudah mengonfirmasi KRS atau sudah divalidasi. Gunakan pencarian untuk melihat seluruh mahasiswa bimbingan.</p>
    @endif

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS Diambil</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($advisees as $m)
                        @php $khs = $khsByMhsw->get($m->MhswID); @endphp
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $m->MhswID }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $m->prodi->Nama ?? $m->ProdiID }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $khs->SKS ?? 0 }}@if($khs?->MaxSKS) / {{ $khs->MaxSKS }}@endif</td>
                            <td class="py-3 px-6 text-center">
                                @if (! $khs)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Belum KRS</span>
                                @elseif ($khs->SetujuPA === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Disetujui</span>
                                @elseif ($khs->KonfirmasiKRS === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Validasi</span>
                                @elseif (filled($khs->SetujuPA))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Ditolak</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Belum Konfirmasi</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                @if ($khs)
                                    <a href="{{ route('dosen.pa.show', $khs) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                        <span class="material-symbols-outlined text-base">fact_check</span>
                                        Validasi KRS
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada mahasiswa bimbingan yang perlu ditampilkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
