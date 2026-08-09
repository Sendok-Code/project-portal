@extends('layouts.admin')

@section('title', 'Kampus - SIAKAD Admin')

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

@section('page-title', 'Data Master: Kampus')
@section('page-subtitle', number_format($kampus->total()) . ' kampus')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Kampus
</button>
@endsection

@section('content')
@if ($errors->any() && old('KampusID'))
    <div x-init="createOpen = true"></div>
@endif


    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Kampus</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kota</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Ruang</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kampus as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->KampusID }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $k->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->Kota ?: '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->ruang_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('kampus.destroy', $k) }}" onsubmit="return confirm('Nonaktifkan kampus {{ $k->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Kampus: {{ $k->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('kampus.update', $k) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Kampus" :value="$k->Nama" required />
                                            <x-form.input name="Kode" label="Kode" :value="$k->Kode" required />
                                        </div>
                                        <x-form.input name="Alamat" label="Alamat" :value="$k->Alamat" />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Kota" label="Kota" :value="$k->Kota" />
                                            <x-form.input name="Telepon" label="Telepon" :value="$k->Telepon" />
                                            <x-form.input name="Fax" label="Fax" :value="$k->Fax" />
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
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data kampus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kampus->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $kampus->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Kampus" max-width="max-w-lg">
        <form method="POST" action="{{ route('kampus.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="KampusID" label="Kode Kampus" :value="old('KampusID')" required />
                <x-form.input name="Nama" label="Nama Kampus" :value="old('Nama')" required />
                <x-form.input name="Kode" label="Kode Singkat" :value="old('Kode')" required />
            </div>
            <x-form.input name="Alamat" label="Alamat" :value="old('Alamat')" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Kota" label="Kota" :value="old('Kota')" />
                <x-form.input name="Telepon" label="Telepon" :value="old('Telepon')" />
                <x-form.input name="Fax" label="Fax" :value="old('Fax')" />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Kampus</button>
            </div>
        </form>
    </x-modal>
@endsection
