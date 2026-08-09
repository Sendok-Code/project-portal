@extends('layouts.admin')

@section('title', 'Mata Kuliah - SIAKAD Admin')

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

@section('page-title', 'Mata Kuliah')
@section('page-subtitle', number_format($mataKuliah->total()) . ' mata kuliah aktif')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Mata Kuliah
</button>
@endsection

@section('content')
@if ($errors->any() && old('MKKode'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
        <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Mata Kuliah</a>
        <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Jadwal Kelas</a>
    </div>

    <form method="GET" action="{{ route('matakuliah.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama atau kode MK..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none">
        </div>
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
            <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Prodi</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q', 'ProdiID']))
            <a href="{{ route('matakuliah.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode &amp; Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Wajib</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($mataKuliah as $mk)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('matakuliah.show', $mk) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $mk->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $mk->MKKode }} · Sesi {{ $mk->Sesi }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $mk->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $mk->SKS }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($mk->Wajib === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Wajib</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container-low text-on-surface-variant border border-outline-variant">Pilihan</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('matakuliah.destroy', $mk) }}" onsubmit="return confirm('Nonaktifkan mata kuliah {{ $mk->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Mata Kuliah: {{ $mk->Nama }}" max-width="max-w-2xl">
                                    <form method="POST" action="{{ route('matakuliah.update', $mk) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="MKKode" label="Kode MK" :value="$mk->MKKode" required />
                                            <x-form.input name="Nama" label="Nama Mata Kuliah" :value="$mk->Nama" required />
                                            <x-form.input name="Nama_en" label="Nama (English)" :value="$mk->Nama_en" />
                                            <x-form.input name="Singkatan" label="Singkatan" :value="$mk->Singkatan" />
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$mk->ProdiID" required />
                                            <x-form.select name="KurikulumID" label="Kurikulum" :options="$kurikulum->pluck('Nama', 'KurikulumID')" :selected="$mk->KurikulumID" required />
                                            <x-form.input name="Sesi" label="Sesi/Semester" type="number" :value="$mk->Sesi" required />
                                            <x-form.input name="SKS" label="Total SKS" type="number" :value="$mk->SKS" required />
                                            <x-form.input name="SKSTatapMuka" label="SKS Tatap Muka" type="number" :value="$mk->SKSTatapMuka" />
                                            <x-form.input name="SKSPraktikum" label="SKS Praktikum" type="number" :value="$mk->SKSPraktikum" />
                                            <x-form.select name="Wajib" label="Sifat" :options="['Y' => 'Wajib', 'N' => 'Pilihan']" :selected="$mk->Wajib" required />
                                            <x-form.input name="Prasyarat" label="Prasyarat (Kode MK)" :value="$mk->Prasyarat" />
                                        </div>
                                        <x-form.textarea name="Deskripsi" label="Deskripsi" :value="$mk->Deskripsi" />
                                        <div>
                                            <span class="block font-label-md text-label-md text-on-surface mb-1.5">Klasifikasi Khusus</span>
                                            <div class="flex flex-wrap gap-x-5 gap-y-2">
                                                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                                                    <input type="hidden" name="TugasAkhir" value="N">
                                                    <input type="checkbox" name="TugasAkhir" value="Y" @checked($mk->TugasAkhir === 'Y')> Tugas Akhir/Skripsi
                                                </label>
                                                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                                                    <input type="hidden" name="Komprehensif" value="N">
                                                    <input type="checkbox" name="Komprehensif" value="Y" @checked($mk->Komprehensif === 'Y')> Komprehensif
                                                </label>
                                                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                                                    <input type="hidden" name="PraktekKerja" value="N">
                                                    <input type="checkbox" name="PraktekKerja" value="Y" @checked($mk->PraktekKerja === 'Y')> Praktek Kerja
                                                </label>
                                                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                                                    <input type="hidden" name="KKN" value="N">
                                                    <input type="checkbox" name="KKN" value="Y" @checked($mk->KKN === 'Y')> KKN
                                                </label>
                                            </div>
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
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data mata kuliah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($mataKuliah->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $mataKuliah->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Mata Kuliah Baru" max-width="max-w-2xl">
        <form method="POST" action="{{ route('matakuliah.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="MKKode" label="Kode MK" :value="old('MKKode')" required />
                <x-form.input name="Nama" label="Nama Mata Kuliah" :value="old('Nama')" required />
                <x-form.input name="Nama_en" label="Nama (English)" :value="old('Nama_en')" />
                <x-form.input name="Singkatan" label="Singkatan" :value="old('Singkatan')" />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
                <x-form.select name="KurikulumID" label="Kurikulum" :options="$kurikulum->pluck('Nama', 'KurikulumID')" :selected="old('KurikulumID')" required />
                <x-form.input name="Sesi" label="Sesi/Semester" type="number" :value="old('Sesi', 1)" required />
                <x-form.input name="SKS" label="Total SKS" type="number" :value="old('SKS')" required />
                <x-form.input name="SKSTatapMuka" label="SKS Tatap Muka" type="number" :value="old('SKSTatapMuka')" />
                <x-form.input name="SKSPraktikum" label="SKS Praktikum" type="number" :value="old('SKSPraktikum')" />
                <x-form.select name="Wajib" label="Sifat" :options="['Y' => 'Wajib', 'N' => 'Pilihan']" :selected="old('Wajib', 'Y')" required />
                <x-form.input name="Prasyarat" label="Prasyarat (Kode MK)" :value="old('Prasyarat')" />
            </div>
            <x-form.textarea name="Deskripsi" label="Deskripsi" :value="old('Deskripsi')" />
            <div>
                <span class="block font-label-md text-label-md text-on-surface mb-1.5">Klasifikasi Khusus</span>
                <div class="flex flex-wrap gap-x-5 gap-y-2">
                    <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                        <input type="hidden" name="TugasAkhir" value="N">
                        <input type="checkbox" name="TugasAkhir" value="Y" @checked(old('TugasAkhir') === 'Y')> Tugas Akhir/Skripsi
                    </label>
                    <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                        <input type="hidden" name="Komprehensif" value="N">
                        <input type="checkbox" name="Komprehensif" value="Y" @checked(old('Komprehensif') === 'Y')> Komprehensif
                    </label>
                    <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                        <input type="hidden" name="PraktekKerja" value="N">
                        <input type="checkbox" name="PraktekKerja" value="Y" @checked(old('PraktekKerja') === 'Y')> Praktek Kerja
                    </label>
                    <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                        <input type="hidden" name="KKN" value="N">
                        <input type="checkbox" name="KKN" value="Y" @checked(old('KKN') === 'Y')> KKN
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Mata Kuliah</button>
            </div>
        </form>
    </x-modal>
@endsection
