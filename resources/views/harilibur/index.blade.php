@extends('layouts.admin')

@section('title', 'Kalender Libur - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Data Master: Kalender Libur')
@section('page-subtitle', number_format($hariLibur->total()) . ' hari libur')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Hari Libur
</button>
@endsection

@section('content')
@if ($errors->any() && old('Tanggal'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('harilibur.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-56">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Libur</label>
            <select name="JenisLiburID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Jenis</option>
                @foreach ($jenisLibur as $j)
                    <option value="{{ $j->JenisLiburID }}" @selected(request('JenisLiburID') === $j->JenisLiburID)>{{ $j->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['JenisLiburID']))
            <a href="{{ route('harilibur.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jenis Libur</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Keterangan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Tidak Ada Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($hariLibur as $h)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ optional($h->Tanggal)->translatedFormat('d M Y') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $h->jenisLibur->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $h->Keterangan ?: '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($h->TidakAdaKuliah === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Ya</span>
                                @else
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">Tidak</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('harilibur.destroy', $h) }}" onsubmit="return confirm('Nonaktifkan hari libur ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Hari Libur" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('harilibur.update', $h) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Tanggal" label="Tanggal" type="date" :value="optional($h->Tanggal)->format('Y-m-d')" required />
                                            <x-form.select name="JenisLiburID" label="Jenis Libur" :options="$jenisLibur->pluck('Nama', 'JenisLiburID')" :selected="$h->JenisLiburID" required />
                                            <x-form.input name="TanggalMulai" label="Tgl Mulai (opsional)" type="date" :value="optional($h->TanggalMulai)->format('Y-m-d')" />
                                            <x-form.input name="TanggalSelesai" label="Tgl Selesai (opsional)" type="date" :value="optional($h->TanggalSelesai)->format('Y-m-d')" />
                                            <x-form.select name="TidakAdaKuliah" label="Tidak Ada Kuliah" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$h->TidakAdaKuliah" required />
                                        </div>
                                        <x-form.textarea name="Keterangan" label="Keterangan" :value="$h->Keterangan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data hari libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($hariLibur->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $hariLibur->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Hari Libur" max-width="max-w-lg">
        <form method="POST" action="{{ route('harilibur.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Tanggal" label="Tanggal" type="date" :value="old('Tanggal')" required />
                <x-form.select name="JenisLiburID" label="Jenis Libur" :options="$jenisLibur->pluck('Nama', 'JenisLiburID')" :selected="old('JenisLiburID')" required />
                <x-form.input name="TanggalMulai" label="Tgl Mulai (opsional)" type="date" :value="old('TanggalMulai')" />
                <x-form.input name="TanggalSelesai" label="Tgl Selesai (opsional)" type="date" :value="old('TanggalSelesai')" />
                <x-form.select name="TidakAdaKuliah" label="Tidak Ada Kuliah" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('TidakAdaKuliah', 'Y')" required />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
