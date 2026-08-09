@extends('layouts.admin')

@section('title', $bipot->Nama . ' - SIAKAD Admin')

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

@section('page-title', $bipot->Nama)
@section('page-subtitle', 'Tahun ' . $bipot->Tahun . ' · ' . ($bipot->prodi->Nama ?? 'Semua Prodi'))

@section('page-actions')
<div class="flex items-center gap-3">
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Tambah Komponen
    </button>
    <a href="{{ route('bipot.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</div>
@endsection

@section('content')
@if ($errors->any() && old('BIPOTNamaID'))
    <div x-init="createOpen = true"></div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Komponen Biaya</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Komponen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Perhitungan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Otomatis</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($bipot->items->where('NA', 'N') as $item)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $item->bipotNama->Nama ?? '-' }}</div>
                            @if ($item->TambahanNama)
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $item->TambahanNama }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right font-body-md text-body-md">
                            {{ (int) $item->TrxID === -1 ? '-' : '' }}Rp{{ number_format($item->Jumlah, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">
                            @if ($item->PerSKS === 'Y') Per SKS
                            @elseif ($item->PerMataKuliah === 'Y') Per Mata Kuliah
                            @elseif ($item->PerSKSPraktek === 'Y') Per SKS Praktek
                            @elseif ($item->PerLab === 'Y') Per Lab
                            @else Flat
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $item->Otomatis === 'Y' ? 'Ya' : 'Tidak' }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('bipot.items.destroy', $item) }}" onsubmit="return confirm('Hapus komponen ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Komponen: {{ $item->bipotNama->Nama ?? '' }}" max-width="max-w-2xl">
                                <form method="POST" action="{{ route('bipot.items.update', $item) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    @include('bipot._item-fields', ['item' => $item])
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada komponen biaya pada skema ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-modal show="createOpen" title="Tambah Komponen Biaya" max-width="max-w-2xl">
    <form method="POST" action="{{ route('bipot.items.store', $bipot) }}" class="space-y-4">
        @csrf
        @include('bipot._item-fields', ['item' => null])
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Komponen</button>
        </div>
    </form>
</x-modal>
@endsection
