@extends('layouts.admin')

@section('title', $wisuda->Nama . ' - SIAKAD Admin')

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

@section('page-title', $wisuda->Nama)
@section('page-subtitle', 'Tgl Wisuda: ' . (optional($wisuda->TglWisuda)->translatedFormat('d M Y') ?? '-'))

@section('page-actions')
<div class="flex items-center gap-3">
    <form method="POST" action="{{ route('wisuda.proses-alumni', $wisuda) }}" onsubmit="return confirm('Proses seluruh wisudawan tervalidasi pada periode ini menjadi alumni? Status akademik mereka akan berubah menjadi Lulus/Keluar.');">
        @csrf
        @method('PUT')
        <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
            <span class="material-symbols-outlined text-lg">school</span>
            Proses Alumni
        </button>
    </form>
    <a href="{{ route('wisuda-dokumen.buku', $wisuda) }}" target="_blank" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">menu_book</span>
        Buku Wisuda
    </a>
    <a href="{{ route('wisuda.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Daftar Wisudawan ({{ $wisuda->wisudawan->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM &amp; Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">IPK</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Validasi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($wisuda->wisudawan as $w)
                    <tr>
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $w->mahasiswa->Nama ?? $w->MhswID }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $w->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ Str::limit($w->Judul, 60) ?: '-' }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ number_format((float) $w->IPK, 2) }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($w->Valid === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Tervalidasi</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('wisudawan-admin.edit', $w) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">fact_check</span>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada wisudawan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
