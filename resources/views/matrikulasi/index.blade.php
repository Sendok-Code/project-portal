@extends('layouts.admin')

@section('title', 'Matrikulasi - SIAKAD Admin')

@section('page-title', 'Batch Matrikulasi')
@section('page-subtitle', $matrikulasi->count() . ' batch')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Batch
</button>
@endsection

@section('content')
@if ($errors->any() && old('TahunID') && !request()->routeIs('*.show'))
    <div x-init="createOpen = true"></div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Batch</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kapasitas</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($matrikulasi as $m)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $m->Nama }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $m->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $m->KapasitasSekarang }} / {{ $m->KapasitasMaksimum }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('matrikulasi.show', $m) }}" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Kelola Peserta">
                                    <span class="material-symbols-outlined text-lg">groups</span>
                                </a>
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('matrikulasi.destroy', $m) }}" onsubmit="return confirm('Nonaktifkan batch ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                        <span class="material-symbols-outlined text-lg">block</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Batch Matrikulasi" max-width="max-w-lg">
                                <form method="POST" action="{{ route('matrikulasi.update', $m) }}" class="space-y-4 text-left">
                                    @csrf @method('PUT')
                                    <x-form.input name="Nama" label="Nama Batch" :value="$m->Nama" required />
                                    <x-form.input name="TahunID" label="Tahun (TahunID)" :value="$m->TahunID" required />
                                    <x-form.input name="KapasitasMaksimum" label="Kapasitas Maksimum" type="number" :value="$m->KapasitasMaksimum" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada batch matrikulasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-modal show="createOpen" title="Tambah Batch Matrikulasi" max-width="max-w-lg">
    <form method="POST" action="{{ route('matrikulasi.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="Nama" label="Nama Batch" :value="old('Nama')" required />
        <x-form.input name="TahunID" label="Tahun (TahunID)" :value="old('TahunID')" placeholder="mis. 20231" required />
        <x-form.input name="KapasitasMaksimum" label="Kapasitas Maksimum" type="number" :value="old('KapasitasMaksimum', 40)" required />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
