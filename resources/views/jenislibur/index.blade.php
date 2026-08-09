@extends('layouts.admin')

@section('title', 'Jenis Libur - SIAKAD Admin')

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

@section('page-title', 'Data Master: Jenis Libur')
@section('page-subtitle', number_format($jenisLibur->total()) . ' jenis libur')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Jenis Libur
</button>
@endsection

@section('content')
@if ($errors->any() && old('JenisLiburID'))
    <div x-init="createOpen = true"></div>
@endif


    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Warna</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Hari Libur</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jenisLibur as $j)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->JenisLiburID }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $j->Nama }}</td>
                            <td class="py-3 px-6">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-4 h-4 rounded-full border border-outline-variant inline-block" style="background-color: {{ $j->Warna }}"></span>
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->Warna }}</span>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->hari_libur_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('jenislibur.destroy', $j) }}" onsubmit="return confirm('Nonaktifkan jenis libur {{ $j->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Jenis Libur: {{ $j->Nama }}" max-width="max-w-md">
                                    <form method="POST" action="{{ route('jenislibur.update', $j) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Jenis Libur" :value="$j->Nama" required />
                                        <x-form.input name="Warna" label="Warna (hex)" type="color" :value="$j->Warna" required />
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$j->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data jenis libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jenisLibur->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jenisLibur->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Jenis Libur" max-width="max-w-md">
        <form method="POST" action="{{ route('jenislibur.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="JenisLiburID" label="Kode" :value="old('JenisLiburID')" required />
            <x-form.input name="Nama" label="Nama Jenis Libur" :value="old('Nama')" required />
            <x-form.input name="Warna" label="Warna (hex)" type="color" :value="old('Warna', '#FFFFFF')" required />
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
