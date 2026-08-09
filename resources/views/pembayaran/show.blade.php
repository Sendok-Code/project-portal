@extends('layouts.admin')

@section('title', 'Bukti Bayar ' . $pembayaran->BayarMhswID . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => true],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Bukti Pembayaran')
@section('page-subtitle', $pembayaran->BayarMhswID)

@section('page-actions')
<a href="{{ route('pembayaran.index', ['MhswID' => $pembayaran->MhswID]) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail Transaksi</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Mahasiswa</dt><dd class="font-body-md text-body-md">{{ $pembayaran->mahasiswa->Nama ?? $pembayaran->MhswID }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal</dt><dd class="font-body-md text-body-md">{{ optional($pembayaran->Tanggal)->translatedFormat('d M Y') ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Bank</dt><dd class="font-body-md text-body-md">{{ $pembayaran->Bank ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">No. Bukti Setoran</dt><dd class="font-body-md text-body-md">{{ $pembayaran->BuktiSetoran ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Total Dibayar</dt><dd class="font-label-md text-label-md">Rp{{ number_format($pembayaran->Jumlah, 0, ',', '.') }}</dd></div>
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Alokasi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Komponen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($pembayaran->detail as $d)
                        <tr>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $d->tagihan->bipotNama->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($d->Jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
