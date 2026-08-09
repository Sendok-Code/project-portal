@extends('layouts.admin')

@section('title', 'Grade IPK - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => true],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Data Master: Grade IPK (UKT)')
@section('page-subtitle', number_format($gradeIPK->total()) . ' grade IPK')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Grade
</button>
@endsection

@section('content')
@if ($errors->any() && old('GradeIPK'))
    <div x-init="createOpen = true"></div>
@endif


    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Grade</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Rentang IPK</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">SKS Min</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Keterangan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($gradeIPK as $g)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $g->GradeIPK }}</td>
                            <td class="py-3 px-6 text-right font-body-sm text-body-sm text-on-surface-variant">{{ $g->IPKMin }} – {{ $g->IPKMax }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">{{ $g->SKSMin }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $g->Keterangan ?: '-' }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('gradeipk.destroy', $g) }}" onsubmit="return confirm('Nonaktifkan grade {{ $g->GradeIPK }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Grade: {{ $g->GradeIPK }}" max-width="max-w-md">
                                    <form method="POST" action="{{ route('gradeipk.update', $g) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="IPKMin" label="IPK Min" type="number" step="0.01" :value="$g->IPKMin" required />
                                            <x-form.input name="IPKMax" label="IPK Max" type="number" step="0.01" :value="$g->IPKMax" required />
                                            <x-form.input name="SKSMin" label="SKS Min" type="number" :value="$g->SKSMin" />
                                        </div>
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$g->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data grade IPK.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($gradeIPK->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $gradeIPK->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Grade IPK" max-width="max-w-md">
        <form method="POST" action="{{ route('gradeipk.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="GradeIPK" label="Kode Grade" :value="old('GradeIPK')" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="IPKMin" label="IPK Min" type="number" step="0.01" :value="old('IPKMin')" required />
                <x-form.input name="IPKMax" label="IPK Max" type="number" step="0.01" :value="old('IPKMax')" required />
                <x-form.input name="SKSMin" label="SKS Min" type="number" :value="old('SKSMin', 0)" />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
