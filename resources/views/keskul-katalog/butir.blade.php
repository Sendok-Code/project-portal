@extends('layouts.admin')

@section('title', 'Katalog Keskul: ' . $subSubUnsur->Nama . ' - SIAKAD Admin')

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

@section('page-title', 'Butir: ' . $subSubUnsur->Nama)
@section('page-subtitle', $butir->count() . ' butir terdaftar')

@section('page-actions')
<div class="flex items-center gap-3">
    <a href="{{ route('keskul-katalog.subsubunsur', $subSubUnsur->SubUnsurID) }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Kembali</a>
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Tambah Butir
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
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Butir</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai Poin</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($butir as $b)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $b->Nama }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $b->Nilai }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('keskul-katalog.butir.destroy', $b) }}" onsubmit="return confirm('Nonaktifkan butir {{ $b->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Butir: {{ $b->Nama }}" max-width="max-w-md">
                                    <form method="POST" action="{{ route('keskul-katalog.butir.update', $b) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Butir" :value="$b->Nama" required />
                                        <x-form.input name="Nilai" label="Nilai Poin" type="number" :value="$b->Nilai" required />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada butir. Tambahkan minimal satu butir dengan nilai poin sebelum mahasiswa bisa mengajukan kegiatan di kategori ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal show="createOpen" title="Tambah Butir" max-width="max-w-md">
        <form method="POST" action="{{ route('keskul-katalog.butir.store', $subSubUnsur) }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Butir" :value="old('Nama')" required placeholder="cth. Juara 1 Tingkat Nasional" />
            <x-form.input name="Nilai" label="Nilai Poin" type="number" :value="old('Nilai', 0)" required />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
