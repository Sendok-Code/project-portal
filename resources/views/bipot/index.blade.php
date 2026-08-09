@extends('layouts.admin')

@section('title', 'Skema Biaya - SIAKAD Admin')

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

@section('page-title', 'Skema Biaya (BIPOT)')
@section('page-subtitle', number_format($bipot->total()) . ' skema biaya')

@section('page-actions')
<div class="flex items-center gap-3">
    <a href="{{ route('laporan-keuangan.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Laporan Keuangan</a>
    <a href="{{ route('tagihan.generate.form') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">bolt</span>
        Generate Tagihan Massal
    </a>
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Tambah Skema
    </button>
</div>
@endsection

@section('content')
@if ($errors->any() && old('Nama') && ! old('MhswID'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
        <a href="{{ route('bipot.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Skema Biaya</a>
        <a href="{{ route('bipot-nama.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Kategori Biaya</a>
        <a href="{{ route('pembayaran.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Pembayaran</a>
    </div>

    <form method="GET" action="{{ route('bipot.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun</label>
            <select name="Tahun" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Tahun</option>
                @foreach ($tahun as $t)
                    <option value="{{ $t->TahunID }}" @selected(request('Tahun') === $t->TahunID)>{{ $t->TahunID }} - {{ $t->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['Tahun']))
            <a href="{{ route('bipot.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Skema</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Default</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($bipot as $b)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('bipot.show', $b) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $b->Nama }}</a>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->Tahun }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->prodi->Nama ?? 'Semua Prodi' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($b->Def === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Default</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('bipot.destroy', $b) }}" onsubmit="return confirm('Nonaktifkan skema {{ $b->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Skema: {{ $b->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('bipot.update', $b) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Skema" :value="$b->Nama" required />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$b->ProdiID" placeholder="Semua Prodi" />
                                            <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="$b->ProgramID" placeholder="Semua Program" />
                                            <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$b->Def" required />
                                        </div>
                                        <x-form.textarea name="Catatan" label="Catatan" :value="$b->Catatan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada skema biaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bipot->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $bipot->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Skema Biaya" max-width="max-w-lg">
        <form method="POST" action="{{ route('bipot.store') }}" class="space-y-4">
            @csrf
            <x-form.input name="Nama" label="Nama Skema" :value="old('Nama')" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="Tahun" label="Tahun Akademik" :options="$tahun->pluck('TahunID', 'TahunID')" :selected="old('Tahun')" required />
                <x-form.select name="Def" label="Jadikan Default" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Def', 'N')" required />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" placeholder="Semua Prodi" />
                <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" placeholder="Semua Program" />
            </div>
            <x-form.textarea name="Catatan" label="Catatan" :value="old('Catatan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Skema</button>
            </div>
        </form>
    </x-modal>
@endsection
