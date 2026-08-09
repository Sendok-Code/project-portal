@extends('layouts.admin')

@section('title', 'Wisuda - SIAKAD Admin')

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

@section('page-title', 'Periode Wisuda')
@section('page-subtitle', number_format($wisuda->total()) . ' periode wisuda')

@section('page-actions')
<div class="flex items-center gap-3">
    <a href="{{ route('wisuda-prasyarat.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Prasyarat Wisuda</a>
    <a href="{{ route('keskul-admin.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Keskul</a>
    <a href="{{ route('alumni.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Alumni</a>
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Tambah Periode
    </button>
</div>
@endsection

@section('content')
@if ($errors->any() && old('PeriodeID'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Periode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tgl Wisuda</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Wisudawan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($wisuda as $w)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('wisuda.show', $w) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $w->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $w->TahunID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ optional($w->TglWisuda)->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $w->wisudawan_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('wisuda.destroy', $w) }}" onsubmit="return confirm('Nonaktifkan periode {{ $w->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Periode: {{ $w->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('wisuda.update', $w) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Periode" :value="$w->Nama" required />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="TglSidang" label="Tgl Sidang" type="date" :value="optional($w->TglSidang)->format('Y-m-d')" />
                                            <x-form.input name="TglWisuda" label="Tgl Wisuda" type="date" :value="optional($w->TglWisuda)->format('Y-m-d')" />
                                            <x-form.input name="TglMulai" label="Tgl Mulai Pendaftaran" type="date" :value="optional($w->TglMulai)->format('Y-m-d')" />
                                            <x-form.input name="TglSelesai" label="Tgl Selesai Pendaftaran" type="date" :value="optional($w->TglSelesai)->format('Y-m-d')" />
                                        </div>
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada periode wisuda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($wisuda->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $wisuda->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Periode Wisuda" max-width="max-w-lg">
        <form method="POST" action="{{ route('wisuda.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Nama" label="Nama Periode" :value="old('Nama')" required />
                <x-form.input name="PeriodeID" label="Kode Periode" :value="old('PeriodeID')" required />
                <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" required />
                <x-form.input name="TglSidang" label="Tgl Sidang" type="date" :value="old('TglSidang')" />
                <x-form.input name="TglWisuda" label="Tgl Wisuda" type="date" :value="old('TglWisuda')" />
                <x-form.input name="TglMulai" label="Tgl Mulai Pendaftaran" type="date" :value="old('TglMulai')" />
                <x-form.input name="TglSelesai" label="Tgl Selesai Pendaftaran" type="date" :value="old('TglSelesai')" />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Periode</button>
            </div>
        </form>
    </x-modal>
@endsection
