@extends('layouts.admin')

@section('title', 'Ruang - SIAKAD Admin')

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

@section('page-title', 'Data Master: Ruang')
@section('page-subtitle', number_format($ruang->total()) . ' ruang')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Ruang
</button>
@endsection

@section('content')
@if ($errors->any() && old('RuangID'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('ruang.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-56">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kampus</label>
            <select name="KampusID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Kampus</option>
                @foreach ($kampus as $k)
                    <option value="{{ $k->KampusID }}" @selected(request('KampusID') === $k->KampusID)>{{ $k->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['KampusID']))
            <a href="{{ route('ruang.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Ruang</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kampus</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kapasitas</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($ruang as $r)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->RuangID }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $r->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->kampus->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->Kapasitas }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('ruang.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan ruang {{ $r->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Ruang: {{ $r->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('ruang.update', $r) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Ruang" :value="$r->Nama" required />
                                            <x-form.input name="RuangInduk" label="Ruang Induk (Gedung)" :value="$r->RuangInduk" />
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.select name="KampusID" label="Kampus" :options="$kampus->pluck('Nama', 'KampusID')" :selected="$r->KampusID" required />
                                            <x-form.select name="ProdiID" label="Prodi Pengampu" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$r->ProdiID" placeholder="Semua Prodi" />
                                            <x-form.input name="Lantai" label="Lantai" type="number" :value="$r->Lantai" />
                                            <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="$r->Kapasitas" />
                                            <x-form.input name="KapasitasUjian" label="Kapasitas Ujian" type="number" :value="$r->KapasitasUjian" />
                                            <x-form.input name="KolomUjian" label="Kolom Ujian" type="number" :value="$r->KolomUjian" />
                                            <x-form.select name="RuangKuliah" label="Ruang Kuliah" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$r->RuangKuliah" required />
                                            <x-form.select name="UntukUSM" label="Untuk USM" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$r->UntukUSM" required />
                                        </div>
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$r->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data ruang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ruang->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $ruang->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Ruang" max-width="max-w-lg">
        <form method="POST" action="{{ route('ruang.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="RuangID" label="Kode Ruang" :value="old('RuangID')" required />
                <x-form.input name="Nama" label="Nama Ruang" :value="old('Nama')" required />
                <x-form.input name="RuangInduk" label="Ruang Induk (Gedung)" :value="old('RuangInduk')" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="KampusID" label="Kampus" :options="$kampus->pluck('Nama', 'KampusID')" :selected="old('KampusID')" required />
                <x-form.select name="ProdiID" label="Prodi Pengampu" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" placeholder="Semua Prodi" />
                <x-form.input name="Lantai" label="Lantai" type="number" :value="old('Lantai', 1)" />
                <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="old('Kapasitas', 0)" />
                <x-form.input name="KapasitasUjian" label="Kapasitas Ujian" type="number" :value="old('KapasitasUjian', 0)" />
                <x-form.input name="KolomUjian" label="Kolom Ujian" type="number" :value="old('KolomUjian', 1)" />
                <x-form.select name="RuangKuliah" label="Ruang Kuliah" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('RuangKuliah', 'Y')" required />
                <x-form.select name="UntukUSM" label="Untuk USM" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('UntukUSM', 'N')" required />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Ruang</button>
            </div>
        </form>
    </x-modal>
@endsection
