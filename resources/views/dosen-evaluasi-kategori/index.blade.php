@extends('layouts.admin')

@section('title', 'Kategori Evaluasi Dosen - SIAKAD Admin')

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

@section('page-title', 'Kategori Evaluasi Dosen')
@section('page-subtitle', number_format($kategori->total()) . ' kategori')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Kategori
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama'))
    <div x-init="createOpen = true"></div>
@endif

<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('dosen-evaluasi.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Periode</a>
    <a href="{{ route('dosen-evaluasi-kategori.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Kategori</a>
    <a href="{{ route('dosen-evaluasi-butir.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Butir Pertanyaan</a>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Kategori</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jumlah Butir</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($kategori as $k)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                        <td class="py-3 px-6 font-label-md text-label-md">{{ $k->Nama }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->butir_count }}</td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" action="{{ route('dosen-evaluasi-kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori {{ $k->Nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>

                            <x-modal show="editOpen" title="Edit Kategori: {{ $k->Nama }}" max-width="max-w-lg">
                                <form method="POST" action="{{ route('dosen-evaluasi-kategori.update', $k) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-form.input name="Nama" label="Nama Kategori" :value="$k->Nama" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($kategori->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $kategori->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Tambah Kategori" max-width="max-w-lg">
    <form method="POST" action="{{ route('dosen-evaluasi-kategori.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="Nama" label="Nama Kategori" :value="old('Nama')" placeholder="Penguasaan Materi" required />
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Kategori</button>
        </div>
    </form>
</x-modal>
@endsection
