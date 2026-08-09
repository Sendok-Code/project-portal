@extends('layouts.admin')

@section('title', 'Katalog Keskul: ' . $subUnsur->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => true],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Sub-Sub-Unsur: ' . $subUnsur->Nama)
@section('page-subtitle', $subSubUnsur->count() . ' sub-sub-unsur terdaftar')

@section('page-actions')
<div class="flex items-center gap-3">
    <a href="{{ route('keskul-katalog.subunsur', $subUnsur->UnsurID) }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Kembali</a>
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Tambah Sub-Sub-Unsur
    </button>
</div>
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
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Sub-Sub-Unsur</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Butir</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($subSubUnsur as $s)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('keskul-katalog.butir', $s) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $s->Nama }}</a>
                            </td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $s->butir_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('keskul-katalog.subsubunsur.destroy', $s) }}" onsubmit="return confirm('Nonaktifkan {{ $s->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit: {{ $s->Nama }}" max-width="max-w-md">
                                    <form method="POST" action="{{ route('keskul-katalog.subsubunsur.update', $s) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Sub-Sub-Unsur" :value="$s->Nama" required />
                                        <x-form.textarea name="English" label="Nama (English)" :value="$s->English" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada sub-sub-unsur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal show="createOpen" title="Tambah Sub-Sub-Unsur" max-width="max-w-md">
        <form method="POST" action="{{ route('keskul-katalog.subsubunsur.store', $subUnsur) }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Sub-Sub-Unsur" :value="old('Nama')" required />
            <x-form.textarea name="English" label="Nama (English)" :value="old('English')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
