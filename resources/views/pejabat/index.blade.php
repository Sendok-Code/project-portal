@extends('layouts.admin')

@section('title', 'Pejabat - SIAKAD Admin')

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

@section('page-title', 'Data Master: Pejabat')
@section('page-subtitle', number_format($pejabat->total()) . ' pejabat')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Pejabat
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif


    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jabatan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Fakultas / Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($pejabat as $p)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $p->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->Jabatan }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->fakultas->Nama ?? $p->prodi->Nama ?? 'Universitas' }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('pejabat.destroy', $p) }}" onsubmit="return confirm('Nonaktifkan pejabat {{ $p->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Pejabat: {{ $p->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('pejabat.update', $p) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Pejabat" :value="$p->Nama" required />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Jabatan" label="Jabatan" :value="$p->Jabatan" required />
                                            <x-form.input name="KodeJabatan" label="Kode Jabatan" :value="$p->KodeJabatan" required />
                                            <x-form.input name="NIP" label="NIP" :value="$p->NIP" />
                                            <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="$p->Urutan" />
                                            <x-form.select name="FakultasID" label="Fakultas" :options="$fakultas->pluck('Nama', 'FakultasID')" :selected="$p->FakultasID" placeholder="Tingkat Universitas" />
                                            <x-form.select name="ProdiID" label="Prodi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$p->ProdiID" placeholder="Tingkat Universitas/Fakultas" />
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
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data pejabat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pejabat->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $pejabat->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Pejabat" max-width="max-w-lg">
        <form method="POST" action="{{ route('pejabat.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Pejabat" :value="old('Nama')" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Jabatan" label="Jabatan" :value="old('Jabatan')" required />
                <x-form.input name="KodeJabatan" label="Kode Jabatan" :value="old('KodeJabatan')" required />
                <x-form.input name="NIP" label="NIP" :value="old('NIP')" />
                <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="old('Urutan', 0)" />
                <x-form.select name="FakultasID" label="Fakultas" :options="$fakultas->pluck('Nama', 'FakultasID')" :selected="old('FakultasID')" placeholder="Tingkat Universitas" />
                <x-form.select name="ProdiID" label="Prodi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" placeholder="Tingkat Universitas/Fakultas" />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Pejabat</button>
            </div>
        </form>
    </x-modal>
@endsection
