@extends('layouts.admin')

@section('title', 'Lokasi KKN - SIAKAD Admin')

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

@section('page-title', 'Lokasi KKN (Nagari)')
@section('page-subtitle', number_format($kknNagari->total()) . ' lokasi penempatan')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Lokasi
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif

    <form method="GET" action="{{ route('kknnagari.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari Nagari</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama lokasi..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q']))
            <a href="{{ route('kknnagari.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Lokasi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">DPL (Dosen Pembimbing)</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Peserta</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kknNagari as $n)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('kknnagari.show', $n) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $n->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $n->NagariID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $n->dosen->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $n->peserta_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('kknnagari.destroy', $n) }}" onsubmit="return confirm('Nonaktifkan lokasi {{ $n->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Lokasi: {{ $n->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('kknnagari.update', $n) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Lokasi" :value="$n->Nama" required />
                                        <x-form.select name="DosenID" label="DPL (Dosen Pembimbing)" :options="$dosen->pluck('Nama', 'Login')" :selected="$n->DosenID" placeholder="Belum ditentukan" />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="KabupatenID" label="Kode Kabupaten" type="number" :value="$n->KabupatenID" />
                                            <x-form.input name="KecamatanID" label="Kode Kecamatan" type="number" :value="$n->KecamatanID" />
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
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada lokasi KKN.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kknNagari->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $kknNagari->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Lokasi KKN" max-width="max-w-lg">
        <form method="POST" action="{{ route('kknnagari.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Lokasi" :value="old('Nama')" required />
            <x-form.select name="DosenID" label="DPL (Dosen Pembimbing)" :options="$dosen->pluck('Nama', 'Login')" :selected="old('DosenID')" placeholder="Belum ditentukan" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="KabupatenID" label="Kode Kabupaten" type="number" :value="old('KabupatenID')" />
                <x-form.input name="KecamatanID" label="Kode Kecamatan" type="number" :value="old('KecamatanID')" />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Lokasi</button>
            </div>
        </form>
    </x-modal>
@endsection
