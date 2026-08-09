@extends('layouts.admin')

@section('title', 'Dosen - SIAKAD Admin')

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

@section('page-title', 'Data Dosen')
@section('page-subtitle', number_format($dosen->total()) . ' dosen aktif')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Dosen
</button>
@endsection

@section('content')
@if ($errors->any() && old('Login') && ! old('MhswID'))
    <div x-init="createOpen = true"></div>
@endif

    <form method="GET" action="{{ route('dosen.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama atau NIDN..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none">
        </div>
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
            <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Prodi</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q', 'ProdiID']))
            <a href="{{ route('dosen.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama &amp; NIDN</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kontak</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($dosen as $d)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('dosen.show', $d) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $d->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $d->NIDN ?: $d->Login }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $d->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $d->Email ?: $d->Handphone ?: '-' }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('dosen.destroy', $d) }}" onsubmit="return confirm('Nonaktifkan dosen {{ $d->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">person_remove</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Dosen: {{ $d->Nama }}" max-width="max-w-xl">
                                    <form method="POST" action="{{ route('dosen.update', $d) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Lengkap" :value="$d->Nama" required />
                                            <x-form.input name="Gelar" label="Gelar" :value="$d->Gelar" />
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$d->ProdiID" />
                                            <x-form.input name="NIDN" label="NIDN" :value="$d->NIDN" />
                                            <x-form.input name="Email" label="Email" type="email" :value="$d->Email" />
                                            <x-form.input name="Handphone" label="Handphone" :value="$d->Handphone" />
                                            <x-form.input name="TempatLahir" label="Tempat Lahir" :value="$d->TempatLahir" />
                                            <x-form.input name="TanggalLahir" label="Tanggal Lahir" type="date" :value="optional($d->TanggalLahir)->format('Y-m-d')" />
                                        </div>
                                        <x-form.textarea name="Alamat" label="Alamat" :value="$d->Alamat" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data dosen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($dosen->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $dosen->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Dosen Baru" max-width="max-w-xl">
        <form method="POST" action="{{ route('dosen.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Login" label="Login" :value="old('Login')" required />
                <x-form.input name="password" label="Kata Sandi Awal" type="password" required />
                <x-form.input name="Nama" label="Nama Lengkap" :value="old('Nama')" required />
                <x-form.input name="Gelar" label="Gelar" :value="old('Gelar')" />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" />
                <x-form.input name="NIDN" label="NIDN" :value="old('NIDN')" />
                <x-form.input name="Email" label="Email" type="email" :value="old('Email')" />
                <x-form.input name="Handphone" label="Handphone" :value="old('Handphone')" />
                <x-form.input name="TempatLahir" label="Tempat Lahir" :value="old('TempatLahir')" />
                <x-form.input name="TanggalLahir" label="Tanggal Lahir" type="date" :value="old('TanggalLahir')" />
            </div>
            <x-form.textarea name="Alamat" label="Alamat" :value="old('Alamat')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Dosen</button>
            </div>
        </form>
    </x-modal>
@endsection
