@extends('layouts.admin')

@section('title', 'Jenis Pilihan MK - SIAKAD Admin')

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

@section('page-title', 'Data Master: Jenis Pilihan MK')
@section('page-subtitle', number_format($jenisPilihan->total()) . ' jenis pilihan')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Jenis Pilihan
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('jenispilihan.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-56">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
            <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Prodi</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['ProdiID']))
            <a href="{{ route('jenispilihan.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Singkatan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Tugas Akhir</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jenisPilihan as $j)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $j->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->Singkatan ?: '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($j->TA === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Ya</span>
                                @else
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">Tidak</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('jenispilihan.destroy', $j) }}" onsubmit="return confirm('Nonaktifkan jenis pilihan {{ $j->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Jenis Pilihan: {{ $j->Nama }}" max-width="max-w-md">
                                    <form method="POST" action="{{ route('jenispilihan.update', $j) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama" :value="$j->Nama" required />
                                        <x-form.input name="Singkatan" label="Singkatan" :value="$j->Singkatan" />
                                        <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$j->ProdiID" required />
                                        <x-form.select name="TA" label="Termasuk Tugas Akhir" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$j->TA" required />
                                        <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="$j->Urutan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data jenis pilihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jenisPilihan->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jenisPilihan->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Jenis Pilihan" max-width="max-w-md">
        <form method="POST" action="{{ route('jenispilihan.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama" :value="old('Nama')" required />
            <x-form.input name="Singkatan" label="Singkatan" :value="old('Singkatan')" />
            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
            <x-form.select name="TA" label="Termasuk Tugas Akhir" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('TA', 'N')" required />
            <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="old('Urutan', 0)" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
