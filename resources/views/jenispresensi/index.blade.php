@extends('layouts.admin')

@section('title', 'Jenis Presensi - SIAKAD Admin')

@section('page-title', 'Data Master: Jenis Presensi')
@section('page-subtitle', $jenisPresensi->count() . ' status kehadiran')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Jenis Presensi
</button>
@endsection

@section('content')
@if ($errors->any() && old('JenisPresensiID'))
    <div x-init="createOpen = true"></div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai (Poin Kehadiran)</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Default</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jenisPresensi as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $r->JenisPresensiID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->Nama }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->Nilai }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($r->Def === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Default</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('jenispresensi.destroy', $r) }}" onsubmit="return confirm('Nonaktifkan jenis presensi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                        <span class="material-symbols-outlined text-lg">block</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Jenis Presensi" max-width="max-w-lg">
                                <form method="POST" action="{{ route('jenispresensi.update', $r) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-form.input name="Nama" label="Nama" :value="$r->Nama" required />
                                    <x-form.input name="Nilai" label="Nilai (Poin Kehadiran)" type="number" :value="$r->Nilai" required />
                                    <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$r->Def" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-modal show="createOpen" title="Tambah Jenis Presensi" max-width="max-w-lg">
    <form method="POST" action="{{ route('jenispresensi.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="JenisPresensiID" label="Kode (maks. 5 karakter)" :value="old('JenisPresensiID')" required />
        <x-form.input name="Nama" label="Nama" :value="old('Nama')" required />
        <x-form.input name="Nilai" label="Nilai (Poin Kehadiran)" type="number" :value="old('Nilai', 1)" required />
        <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Def', 'N')" required />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
