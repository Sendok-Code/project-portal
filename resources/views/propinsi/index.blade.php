@extends('layouts.admin')

@section('title', 'Propinsi & Kabupaten/Kota - SIAKAD Admin')

@section('page-title', 'Data Master: Propinsi & Kabupaten/Kota')
@section('page-subtitle', number_format($propinsi->total()) . ' kabupaten/kota')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Kabupaten/Kota
</button>
@endsection

@section('content')
@if ($errors->any() && old('PropinsiID'))
    <div x-init="createOpen = true"></div>
@endif

<form method="GET" action="{{ route('propinsi.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-64">
        <x-form.select name="PropinsiID" label="Provinsi" :options="$propinsiOptions->pluck('NamaPropinsi', 'PropinsiID')" :selected="request('PropinsiID')" />
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    @if (request()->hasAny(['PropinsiID']))
        <a href="{{ route('propinsi.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Provinsi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kabupaten/Kota</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($propinsi as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $r->NamaPropinsi }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->NamaDaerah }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('propinsi.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan kabupaten/kota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                        <span class="material-symbols-outlined text-lg">block</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Kabupaten/Kota" max-width="max-w-lg">
                                <form method="POST" action="{{ route('propinsi.update', $r) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-form.input name="NamaPropinsi" label="Nama Provinsi" :value="$r->NamaPropinsi" required />
                                    <p class="font-body-sm text-body-sm text-on-surface-variant -mt-2">Mengubah nama provinsi akan berlaku untuk semua kabupaten/kota di provinsi ini.</p>
                                    <x-form.input name="NamaDaerah" label="Nama Kabupaten/Kota" :value="$r->NamaDaerah" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($propinsi->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $propinsi->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Tambah Kabupaten/Kota" max-width="max-w-lg">
    <form method="POST" action="{{ route('propinsi.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="PropinsiID" label="Kode Provinsi" :value="old('PropinsiID')" required />
        <p class="font-body-sm text-body-sm text-on-surface-variant -mt-2">Pakai kode provinsi yang sudah ada untuk menambah kabupaten/kota baru ke provinsi itu, atau kode baru untuk provinsi baru (pemekaran).</p>
        <x-form.input name="NamaPropinsi" label="Nama Provinsi" :value="old('NamaPropinsi')" required />
        <x-form.input name="NamaDaerah" label="Nama Kabupaten/Kota" :value="old('NamaDaerah')" required />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
