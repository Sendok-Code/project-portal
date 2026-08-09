@extends('layouts.admin')

@section('title', 'Skala Nilai - SIAKAD Admin')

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

@section('page-title', 'Data Master: Skala Nilai')
@section('page-subtitle', number_format($nilai->total()) . ' skala nilai')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Nilai
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('nilai.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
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
            <a href="{{ route('nilai.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Huruf</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Bobot</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Rentang Angka</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Lulus</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($nilai as $n)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $n->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $n->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">{{ $n->Bobot }}</td>
                            <td class="py-3 px-6 text-right font-body-sm text-body-sm text-on-surface-variant">{{ $n->NilaiMin }} – {{ $n->NilaiMax }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($n->Lulus === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Tidak Lulus</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('nilai.destroy', $n) }}" onsubmit="return confirm('Nonaktifkan nilai {{ $n->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Nilai: {{ $n->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('nilai.update', $n) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Huruf Mutu" :value="$n->Nama" required />
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$n->ProdiID" required />
                                            <x-form.input name="Bobot" label="Bobot" type="number" step="0.01" :value="$n->Bobot" required />
                                            <x-form.input name="MaxSKS" label="Max SKS" type="number" :value="$n->MaxSKS" />
                                            <x-form.input name="NilaiMin" label="Nilai Angka Min" type="number" step="0.01" :value="$n->NilaiMin" required />
                                            <x-form.input name="NilaiMax" label="Nilai Angka Max" type="number" step="0.01" :value="$n->NilaiMax" required />
                                            <x-form.select name="Lulus" label="Status Lulus" :options="['Y' => 'Lulus', 'N' => 'Tidak Lulus']" :selected="$n->Lulus" required />
                                            <x-form.select name="BisaRemedial" label="Bisa Remedial" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$n->BisaRemedial" required />
                                            <x-form.select name="HitungIPK" label="Dihitung ke IPK" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$n->HitungIPK" required />
                                        </div>
                                        <x-form.input name="Deskripsi" label="Deskripsi" :value="$n->Deskripsi" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data skala nilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($nilai->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $nilai->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Skala Nilai" max-width="max-w-lg">
        <form method="POST" action="{{ route('nilai.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Nama" label="Huruf Mutu" :value="old('Nama')" required />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
                <x-form.input name="Bobot" label="Bobot" type="number" step="0.01" :value="old('Bobot')" required />
                <x-form.input name="MaxSKS" label="Max SKS" type="number" :value="old('MaxSKS', 0)" />
                <x-form.input name="NilaiMin" label="Nilai Angka Min" type="number" step="0.01" :value="old('NilaiMin')" required />
                <x-form.input name="NilaiMax" label="Nilai Angka Max" type="number" step="0.01" :value="old('NilaiMax')" required />
                <x-form.select name="Lulus" label="Status Lulus" :options="['Y' => 'Lulus', 'N' => 'Tidak Lulus']" :selected="old('Lulus', 'Y')" required />
                <x-form.select name="BisaRemedial" label="Bisa Remedial" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('BisaRemedial', 'N')" required />
                <x-form.select name="HitungIPK" label="Dihitung ke IPK" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('HitungIPK', 'Y')" required />
            </div>
            <x-form.input name="Deskripsi" label="Deskripsi" :value="old('Deskripsi')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
