@extends('layouts.admin')

@section('title', 'Program Studi - SIAKAD Admin')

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

@section('page-title', 'Data Master: Program Studi')
@section('page-subtitle', number_format($prodi->total()) . ' program studi')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Prodi
</button>
@endsection

@section('content')
@if ($errors->any() && old('ProdiID'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('prodi.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari Prodi</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama prodi..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <div class="w-56">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Fakultas</label>
            <select name="FakultasID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Fakultas</option>
                @foreach ($fakultas as $f)
                    <option value="{{ $f->FakultasID }}" @selected(request('FakultasID') === $f->FakultasID)>{{ $f->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q', 'FakultasID']))
            <a href="{{ route('prodi.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Fakultas</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jenjang</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($prodi as $p)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->ProdiID }}</td>
                            <td class="py-3 px-6">
                                <a href="{{ route('prodi.show', $p) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $p->Nama }}</a>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->fakultas->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->jenjang->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $p->mahasiswa_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('prodi.destroy', $p) }}" onsubmit="return confirm('Nonaktifkan prodi {{ $p->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Prodi: {{ $p->Nama }}" max-width="max-w-2xl">
                                    <form method="POST" action="{{ route('prodi.update', $p) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Prodi" :value="$p->Nama" required />
                                            <x-form.input name="Nama_en" label="Nama (English)" :value="$p->Nama_en" />
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.select name="FakultasID" label="Fakultas" :options="$fakultas->pluck('Nama', 'FakultasID')" :selected="$p->FakultasID" required />
                                            <x-form.select name="JenjangID" label="Jenjang" :options="$jenjang->pluck('Nama', 'JenjangID')" :selected="$p->JenjangID" />
                                            <x-form.input name="Gelar" label="Gelar" :value="$p->Gelar" />
                                            <x-form.input name="GelarLengkap" label="Gelar Lengkap" :value="$p->GelarLengkap" />
                                            <x-form.input name="Jurusan" label="Jurusan" :value="$p->Jurusan" />
                                            <x-form.input name="Akreditasi" label="Akreditasi" :value="$p->Akreditasi" />
                                            <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="$p->Urutan" />
                                            <x-form.input name="Telepon" label="Telepon" :value="$p->Telepon" />
                                            <x-form.input name="Email" label="Email" type="email" :value="$p->Email" />
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Pejabat" label="Nama Kaprodi" :value="$p->Pejabat" />
                                            <x-form.input name="Jabatan" label="Jabatan" :value="$p->Jabatan" />
                                            <x-form.input name="Wakil" label="Wakil Kaprodi" :value="$p->Wakil" />
                                            <x-form.input name="NIDN" label="NIDN Kaprodi" :value="$p->NIDN" />
                                            <x-form.input name="NIP" label="NIP Kaprodi" :value="$p->NIP" />
                                            <x-form.input name="TotalSKS" label="Total SKS Lulus" type="number" :value="$p->TotalSKS" />
                                            <x-form.input name="BatasStudi" label="Batas Studi (semester)" type="number" :value="$p->BatasStudi" />
                                        </div>
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$p->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($prodi->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $prodi->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Program Studi" max-width="max-w-2xl">
        <form method="POST" action="{{ route('prodi.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="ProdiID" label="Kode Prodi" :value="old('ProdiID')" required />
                <x-form.input name="Nama" label="Nama Prodi" :value="old('Nama')" required />
                <x-form.input name="Nama_en" label="Nama (English)" :value="old('Nama_en')" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="FakultasID" label="Fakultas" :options="$fakultas->pluck('Nama', 'FakultasID')" :selected="old('FakultasID')" required />
                <x-form.select name="JenjangID" label="Jenjang" :options="$jenjang->pluck('Nama', 'JenjangID')" :selected="old('JenjangID')" />
                <x-form.input name="Gelar" label="Gelar" :value="old('Gelar')" />
                <x-form.input name="GelarLengkap" label="Gelar Lengkap" :value="old('GelarLengkap')" />
                <x-form.input name="Jurusan" label="Jurusan" :value="old('Jurusan')" />
                <x-form.input name="Akreditasi" label="Akreditasi" :value="old('Akreditasi')" />
                <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="old('Urutan', 0)" />
                <x-form.input name="Telepon" label="Telepon" :value="old('Telepon')" />
                <x-form.input name="Email" label="Email" type="email" :value="old('Email')" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Pejabat" label="Nama Kaprodi" :value="old('Pejabat')" />
                <x-form.input name="Jabatan" label="Jabatan" :value="old('Jabatan')" />
                <x-form.input name="Wakil" label="Wakil Kaprodi" :value="old('Wakil')" />
                <x-form.input name="NIDN" label="NIDN Kaprodi" :value="old('NIDN')" />
                <x-form.input name="NIP" label="NIP Kaprodi" :value="old('NIP')" />
                <x-form.input name="TotalSKS" label="Total SKS Lulus" type="number" :value="old('TotalSKS', 144)" />
                <x-form.input name="BatasStudi" label="Batas Studi (semester)" type="number" :value="old('BatasStudi', 14)" />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Prodi</button>
            </div>
        </form>
    </x-modal>
@endsection
