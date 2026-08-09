@extends('layouts.admin')

@section('title', 'Level Akses - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
@endphp

@section('page-title', 'Level Akses Staf')
@section('page-subtitle', $level->count() . ' level terdaftar')

@section('page-actions')
<a href="{{ route('karyawan.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Akun Staf</a>
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Level
</button>
@endsection

@section('content')
@if ($errors->any() && old('Nama') && ! old('Login'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">ID</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Level</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Superuser</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jumlah Staf</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($level as $l)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $l->LevelID }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $l->Nama }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($l->Superuser === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Ya</span>
                                @else
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">Tidak</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $l->karyawan()->where('NA', 'N')->count() }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('level.destroy', $l) }}" onsubmit="return confirm('Nonaktifkan level {{ $l->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Level: {{ $l->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('level.update', $l) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Level" :value="$l->Nama" required />
                                        <x-form.select name="Superuser" label="Superuser (akses penuh)" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$l->Superuser" required />
                                        <x-form.select name="Tampak" label="Tampak di Daftar" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$l->Tampak" required />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada level akses.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal show="createOpen" title="Tambah Level Akses" max-width="max-w-lg">
        <form method="POST" action="{{ route('level.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Level" :value="old('Nama')" required placeholder="cth. BAA, Keuangan, Jurusan" />
            <x-form.select name="Superuser" label="Superuser (akses penuh)" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Superuser', 'N')" required />
            <x-form.select name="Tampak" label="Tampak di Daftar" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Tampak', 'Y')" required />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
