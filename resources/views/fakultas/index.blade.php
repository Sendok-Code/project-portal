@extends('layouts.admin')

@section('title', 'Fakultas - SIAKAD Admin')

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

@section('page-title', 'Data Master: Fakultas')
@section('page-subtitle', number_format($fakultas->total()) . ' fakultas')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Fakultas
</button>
@endsection

@section('content')
@if ($errors->any() && old('FakultasID'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('fakultas.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari Fakultas</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama fakultas..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q']))
            <a href="{{ route('fakultas.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Fakultas</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($fakultas as $f)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $f->FakultasID }}</td>
                            <td class="py-3 px-6">
                                <a href="{{ route('fakultas.show', $f) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $f->Nama }}</a>
                            </td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $f->prodi_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('fakultas.destroy', $f) }}" onsubmit="return confirm('Nonaktifkan fakultas {{ $f->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Fakultas: {{ $f->Nama }}" max-width="max-w-2xl">
                                    <form method="POST" action="{{ route('fakultas.update', $f) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Fakultas" :value="$f->Nama" required />
                                            <x-form.input name="Singkatan" label="Singkatan" :value="$f->Singkatan" required />
                                        </div>
                                        <x-form.input name="NamaLengkap" label="Nama Lengkap Resmi" :value="$f->NamaLengkap" required />
                                        <x-form.input name="NamaLengkap_en" label="Nama Lengkap (English)" :value="$f->NamaLengkap_en" />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Pejabat" label="Nama Dekan" :value="$f->Pejabat" />
                                            <x-form.input name="Jabatan" label="Jabatan" :value="$f->Jabatan" />
                                            <x-form.input name="Wakil" label="Wakil Dekan" :value="$f->Wakil" />
                                            <x-form.input name="NIDN" label="NIDN Dekan" :value="$f->NIDN" />
                                        </div>
                                        <x-form.input name="Alamat" label="Alamat" :value="$f->Alamat" />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Kota" label="Kota" :value="$f->Kota" />
                                            <x-form.input name="Propinsi" label="Propinsi" :value="$f->Propinsi" />
                                            <x-form.input name="Telepon" label="Telepon" :value="$f->Telepon" />
                                            <x-form.input name="Fax" label="Fax" :value="$f->Fax" />
                                            <x-form.input name="Email" label="Email" type="email" :value="$f->Email" />
                                            <x-form.input name="Website" label="Website" :value="$f->Website" />
                                        </div>
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$f->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data fakultas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($fakultas->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $fakultas->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Fakultas" max-width="max-w-2xl">
        <form method="POST" action="{{ route('fakultas.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="FakultasID" label="Kode Fakultas" :value="old('FakultasID')" required />
                <x-form.input name="Nama" label="Nama Fakultas" :value="old('Nama')" required />
                <x-form.input name="Singkatan" label="Singkatan" :value="old('Singkatan')" required />
            </div>
            <x-form.input name="NamaLengkap" label="Nama Lengkap Resmi" :value="old('NamaLengkap')" required />
            <x-form.input name="NamaLengkap_en" label="Nama Lengkap (English)" :value="old('NamaLengkap_en')" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Pejabat" label="Nama Dekan" :value="old('Pejabat')" />
                <x-form.input name="Jabatan" label="Jabatan" :value="old('Jabatan')" />
                <x-form.input name="Wakil" label="Wakil Dekan" :value="old('Wakil')" />
                <x-form.input name="NIDN" label="NIDN Dekan" :value="old('NIDN')" />
            </div>
            <x-form.input name="Alamat" label="Alamat" :value="old('Alamat')" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Kota" label="Kota" :value="old('Kota')" />
                <x-form.input name="Propinsi" label="Propinsi" :value="old('Propinsi')" />
                <x-form.input name="Telepon" label="Telepon" :value="old('Telepon')" />
                <x-form.input name="Fax" label="Fax" :value="old('Fax')" />
                <x-form.input name="Email" label="Email" type="email" :value="old('Email')" />
                <x-form.input name="Website" label="Website" :value="old('Website')" />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Fakultas</button>
            </div>
        </form>
    </x-modal>
@endsection
