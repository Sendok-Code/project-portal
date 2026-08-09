@extends('layouts.admin')

@section('title', 'Butir Pertanyaan Evaluasi Dosen - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => true],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Butir Pertanyaan Evaluasi Dosen')
@section('page-subtitle', number_format($butir->total()) . ' butir pertanyaan (maks. 28 per periode)')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Butir
</button>
@endsection

@section('content')
@if ($errors->any() && old('Pertanyaan'))
    <div x-init="createOpen = true"></div>
@endif

<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('dosen-evaluasi.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Periode</a>
    <a href="{{ route('dosen-evaluasi-kategori.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Kategori</a>
    <a href="{{ route('dosen-evaluasi-butir.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Butir Pertanyaan</a>
</div>

<form method="GET" action="{{ route('dosen-evaluasi-butir.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
        <input type="text" name="TahunID" value="{{ request('TahunID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pertanyaan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($butir as $b)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->TahunID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->kategori->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 font-label-md text-label-md">{{ \Illuminate\Support\Str::limit($b->Pertanyaan, 80) }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('dosen-evaluasi-butir.destroy', $b) }}" onsubmit="return confirm('Hapus butir pertanyaan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Butir Pertanyaan" max-width="max-w-lg">
                                <form method="POST" action="{{ route('dosen-evaluasi-butir.update', $b) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <x-form.input name="TahunID" label="Tahun Akademik" :value="$b->TahunID" required />
                                        <x-form.select name="KategoriID" label="Kategori" :options="$kategori->pluck('Nama', 'KategoriID')" :selected="$b->KategoriID" required />
                                    </div>
                                    <x-form.textarea name="Pertanyaan" label="Pertanyaan" :value="$b->Pertanyaan" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada butir pertanyaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($butir->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $butir->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Tambah Butir Pertanyaan" max-width="max-w-lg">
    <form method="POST" action="{{ route('dosen-evaluasi-butir.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" placeholder="20261" required />
            <x-form.select name="KategoriID" label="Kategori" :options="$kategori->pluck('Nama', 'KategoriID')" :selected="old('KategoriID')" required />
        </div>
        <x-form.textarea name="Pertanyaan" label="Pertanyaan" :value="old('Pertanyaan')" required />
        <x-form.select name="JenisJawaban" label="Jenis Jawaban" :options="['G' => 'Skala 1-5', 'D' => 'Ya/Tidak']" :selected="old('JenisJawaban', 'G')" />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Butir</button>
        </div>
    </form>
</x-modal>
@endsection
