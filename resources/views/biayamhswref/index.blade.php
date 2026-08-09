@extends('layouts.admin')

@section('title', 'Referensi Biaya Mahasiswa - SIAKAD Admin')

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

@section('page-title', 'Data Master: Referensi Biaya Mahasiswa')
@section('page-subtitle', number_format($biayaMhswRef->total()) . ' referensi biaya')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Referensi
</button>
@endsection

@section('content')
@if ($errors->any() && old('JenjangID'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('biayamhswref.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
            <input type="text" name="TahunID" value="{{ request('TahunID') }}" placeholder="20261" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['TahunID']))
            <a href="{{ route('biayamhswref.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jenjang</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Program</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Sesi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Biaya</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($biayaMhswRef as $r)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $r->jenjang->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->program->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->TahunID }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->Sesi }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($r->Biaya, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('biayamhswref.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan referensi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Referensi Biaya" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('biayamhswref.update', $r) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.select name="JenjangID" label="Jenjang" :options="$jenjang->pluck('Nama', 'JenjangID')" :selected="$r->JenjangID" required />
                                            <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="$r->ProgramID" required />
                                            <x-form.input name="TahunID" label="Tahun Akademik" :value="$r->TahunID" required />
                                            <x-form.input name="Sesi" label="Sesi" type="number" :value="$r->Sesi" required />
                                            <x-form.input name="Biaya" label="Biaya (Rp)" type="number" :value="$r->Biaya" required />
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
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data referensi biaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($biayaMhswRef->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $biayaMhswRef->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Referensi Biaya" max-width="max-w-lg">
        <form method="POST" action="{{ route('biayamhswref.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="JenjangID" label="Jenjang" :options="$jenjang->pluck('Nama', 'JenjangID')" :selected="old('JenjangID')" required />
                <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" required />
                <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" required />
                <x-form.input name="Sesi" label="Sesi" type="number" :value="old('Sesi', 1)" required />
                <x-form.input name="Biaya" label="Biaya (Rp)" type="number" :value="old('Biaya')" required />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
