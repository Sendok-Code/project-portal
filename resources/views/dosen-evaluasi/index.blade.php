@extends('layouts.admin')

@section('title', 'Periode Evaluasi Dosen - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => true],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Evaluasi Dosen (EDOM)')
@section('page-subtitle', number_format($periode->total()) . ' periode evaluasi')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Periode
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif

<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('dosen-evaluasi.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Periode</a>
    <a href="{{ route('dosen-evaluasi-kategori.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Kategori</a>
    <a href="{{ route('dosen-evaluasi-butir.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Butir Pertanyaan</a>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Periode</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun Akademik</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jumlah Butir</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($periode as $p)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $p->Nama }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $p->butir_count }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($p->NA === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Nonaktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('dosen-evaluasi.destroy', $p) }}" onsubmit="return confirm('Nonaktifkan periode {{ $p->Nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                        <span class="material-symbols-outlined text-lg">block</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Periode: {{ $p->Nama }}" max-width="max-w-lg">
                                <form method="POST" action="{{ route('dosen-evaluasi.update', $p) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <x-form.input name="Nama" label="Nama Periode" :value="$p->Nama" required />
                                        <x-form.input name="TahunID" label="Tahun Akademik" :value="$p->TahunID" required />
                                        <x-form.select name="NA" label="Status" :options="['N' => 'Aktif', 'Y' => 'Nonaktif']" :selected="$p->NA" />
                                    </div>
                                    <x-form.textarea name="Catatan" label="Catatan" :value="$p->Catatan" />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada periode evaluasi dosen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($periode->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $periode->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Tambah Periode Evaluasi Dosen" max-width="max-w-lg">
    <form method="POST" action="{{ route('dosen-evaluasi.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="Nama" label="Nama Periode" :value="old('Nama')" placeholder="EDOM Ganjil 2026/2027" required />
            <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" placeholder="20261" required />
        </div>
        <x-form.textarea name="Catatan" label="Catatan" :value="old('Catatan')" />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Periode</button>
        </div>
    </form>
</x-modal>
@endsection
