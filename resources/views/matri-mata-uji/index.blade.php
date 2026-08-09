@extends('layouts.admin')

@section('title', 'Mata Uji Matrikulasi - SIAKAD Admin')

@section('page-title', 'Data Master: Mata Uji Matrikulasi')
@section('page-subtitle', $matriMataUji->count() . ' mata uji')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Mata Uji
</button>
@endsection

@section('content')
@if ($errors->any() && old('MatriMataUjiID'))
    <div x-init="createOpen = true"></div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Keterangan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($matriMataUji as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $r->MatriMataUjiID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $r->Nama }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->Keterangan }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('matri-mata-uji.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan mata uji ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                        <span class="material-symbols-outlined text-lg">block</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Mata Uji Matrikulasi" max-width="max-w-lg">
                                <form method="POST" action="{{ route('matri-mata-uji.update', $r) }}" class="space-y-4 text-left">
                                    @csrf @method('PUT')
                                    <x-form.input name="Nama" label="Nama" :value="$r->Nama" required />
                                    <x-form.textarea name="Keterangan" label="Keterangan" :value="$r->Keterangan" rows="2" />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-modal show="createOpen" title="Tambah Mata Uji Matrikulasi" max-width="max-w-lg">
    <form method="POST" action="{{ route('matri-mata-uji.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="MatriMataUjiID" label="Kode (maks. 10 karakter)" :value="old('MatriMataUjiID')" required />
        <x-form.input name="Nama" label="Nama" :value="old('Nama')" required />
        <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" rows="2" />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
