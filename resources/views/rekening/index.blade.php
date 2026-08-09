@extends('layouts.admin')

@section('title', 'Rekening - SIAKAD Admin')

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

@section('page-title', 'Data Master: Rekening')
@section('page-subtitle', number_format($rekening->total()) . ' rekening')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Rekening
</button>
@endsection

@section('content')
@if ($errors->any() && old('RekeningID'))
    <div x-init="createOpen = true"></div>
@endif


    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">No. Rekening</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Bank</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Default</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($rekening as $r)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->RekeningID }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $r->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->Bank }}{{ $r->Cabang ? ' · '.$r->Cabang : '' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($r->Def === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Default</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('rekening.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan rekening {{ $r->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Rekening: {{ $r->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('rekening.update', $r) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Rekening" :value="$r->Nama" required />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Bank" label="Bank" :value="$r->Bank" required />
                                            <x-form.input name="Cabang" label="Cabang" :value="$r->Cabang" />
                                            <x-form.input name="COAID" label="Kode COA" :value="$r->COAID" />
                                            <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$r->Def" required />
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
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data rekening.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rekening->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $rekening->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Rekening" max-width="max-w-lg">
        <form method="POST" action="{{ route('rekening.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="RekeningID" label="No. Rekening" :value="old('RekeningID')" required />
            <x-form.input name="Nama" label="Nama Rekening" :value="old('Nama')" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Bank" label="Bank" :value="old('Bank')" required />
                <x-form.input name="Cabang" label="Cabang" :value="old('Cabang')" />
                <x-form.input name="COAID" label="Kode COA" :value="old('COAID')" />
                <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Def', 'N')" required />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Rekening</button>
            </div>
        </form>
    </x-modal>
@endsection
