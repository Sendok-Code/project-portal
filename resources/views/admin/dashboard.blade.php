@extends('layouts.admin')

@section('title', 'Dashboard Admin - SIAKAD')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => true],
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

@section('page-title', 'Ringkasan Portal')
@section('page-subtitle', 'Gambaran umum data akademik, keuangan, dan penerimaan mahasiswa baru.')

@if (auth('karyawan')->user()?->isSuperuser())
    @section('page-actions')
    <a href="{{ route('karyawan.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">manage_accounts</span>
        Akun Staf
    </a>
    @endsection
@endif

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <div class="flex items-center justify-between mb-3">
            <span class="bg-blue-50 text-secondary p-2.5 rounded-lg"><span class="material-symbols-outlined">school</span></span>
        </div>
        <div class="text-3xl font-bold text-on-surface">{{ number_format($stats['mahasiswa_aktif']) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Mahasiswa Aktif</p>
        <a href="{{ route('mahasiswa.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">Lihat data <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
    </div>
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <div class="flex items-center justify-between mb-3">
            <span class="bg-purple-50 text-purple-700 p-2.5 rounded-lg"><span class="material-symbols-outlined">diversity_3</span></span>
        </div>
        <div class="text-3xl font-bold text-on-surface">{{ number_format($stats['dosen_aktif']) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dosen Aktif</p>
        <a href="{{ route('dosen.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">Lihat data <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
    </div>
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <div class="flex items-center justify-between mb-3">
            <span class="bg-amber-50 text-amber-700 p-2.5 rounded-lg"><span class="material-symbols-outlined">menu_book</span></span>
        </div>
        <div class="text-3xl font-bold text-on-surface">{{ number_format($stats['mata_kuliah']) }}</div>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Mata Kuliah</p>
        <a href="{{ route('jadwal.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm hover:underline">{{ number_format($stats['jadwal_aktif']) }} kelas terjadwal <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
    </div>
    <div class="bg-primary-container rounded-xl p-card-padding text-white elevation-1 relative overflow-hidden group">
        <div class="relative z-10">
            <span class="bg-white/10 text-white p-2.5 rounded-lg inline-flex"><span class="material-symbols-outlined">payments</span></span>
            <div class="text-3xl font-bold mt-3">Rp{{ number_format($stats['tagihan_outstanding'], 0, ',', '.') }}</div>
            <p class="font-body-sm text-body-sm text-on-primary-container mt-1">Total Tagihan Belum Lunas</p>
            <a href="{{ route('tagihan.index') }}" class="mt-3 inline-flex items-center gap-1 text-secondary-fixed font-label-sm text-label-sm hover:underline">Lihat tagihan <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
        </div>
        <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 group-hover:rotate-12 transition-transform duration-500">account_balance_wallet</span>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter">
    <!-- PMB: recent applicants -->
    <div class="col-span-12 lg:col-span-7 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant flex items-center justify-between bg-surface-container-lowest">
            <div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Pendaftar PMB Terbaru</h3>
                @if ($periodeAktif)
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Periode aktif: {{ $periodeAktif->Nama }} &middot; {{ number_format($stats['aplikan_periode_ini']) }} pendaftar</p>
                @endif
            </div>
            <a href="{{ route('aplikan.index') }}" class="text-secondary font-label-md text-label-md hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($aplikanTerbaru as $aplikan)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <a href="{{ route('aplikan.show', $aplikan) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $aplikan->Nama ?? $aplikan->AplikanID }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $aplikan->AplikanID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $aplikan->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">{{ $aplikan->statusAplikan->Nama ?? $aplikan->StatusAplikanID }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upcoming wisuda + shortcuts -->
    <div class="col-span-12 lg:col-span-5 space-y-gutter">
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-emerald-50 text-emerald-700 p-3 rounded-xl"><span class="material-symbols-outlined">school</span></div>
                <div>
                    <h3 class="font-headline-sm text-headline-sm">Wisuda Mendatang</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $stats['wisuda_mendatang'] }} periode terjadwal</p>
                </div>
            </div>
            <div class="space-y-3">
                @forelse ($wisudaMendatang as $wisuda)
                    <a href="{{ route('wisuda.show', $wisuda) }}" class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg hover:bg-surface-container transition-colors">
                        <div>
                            <div class="font-label-md text-label-md">{{ $wisuda->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $wisuda->TglWisuda?->translatedFormat('d M Y') ?? '-' }}</div>
                        </div>
                        <span class="material-symbols-outlined text-on-surface-variant text-sm">chevron_right</span>
                    </a>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada periode wisuda mendatang.</p>
                @endforelse
            </div>
        </div>
        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Akses Cepat</h3>
            <div class="space-y-2">
                <div class="w-full flex items-center justify-between p-3 rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">volunteer_activism</span>
                        <span class="font-label-md text-label-md">Peserta KKN</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">{{ number_format($stats['kkn_aktif']) }} aktif</span>
                </div>
                <a href="{{ route('pmbperiod.index') }}" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors group">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">event_note</span>
                        <span class="font-label-md text-label-md">Periode PMB</span>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant text-sm">chevron_right</span>
                </a>
                <a href="{{ route('pembayaran.index') }}" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors group">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">receipt_long</span>
                        <span class="font-label-md text-label-md">Pembayaran</span>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant text-sm">chevron_right</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
