@extends('layouts.admin')

@section('title', 'Kategori Biaya - SIAKAD Admin')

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

@section('page-title', 'Kategori Biaya (BIPOT Nama)')
@section('page-subtitle', $bipotNama->count() . ' kategori terdaftar')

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
        <a href="{{ route('bipot.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Skema Biaya</a>
        <a href="{{ route('bipot-nama.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Kategori Biaya</a>
        <a href="{{ route('pembayaran.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Pembayaran</a>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Singkatan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jenis</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Diskon</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kena Denda</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($bipotNama as $b)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $b->Nama }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->Singkatan ?: '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ((int) $b->TrxID === 1)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">Tagihan</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Potongan</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $b->Diskon === 'Y' ? 'Ya' : 'Tidak' }}</td>
                            <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $b->KenaDenda === 'Y' ? 'Ya' : 'Tidak' }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('bipot-nama.destroy', $b) }}" onsubmit="return confirm('Nonaktifkan kategori {{ $b->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Kategori: {{ $b->Nama }}" max-width="max-w-lg">
                                    <form method="POST" action="{{ route('bipot-nama.update', $b) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Kategori" :value="$b->Nama" required />
                                            <x-form.input name="Singkatan" label="Singkatan" :value="$b->Singkatan" />
                                            <x-form.select name="TrxID" label="Jenis" :options="[1 => 'Tagihan (Charge)', -1 => 'Potongan (Diskon)']" :selected="$b->TrxID" required />
                                            <x-form.select name="RekeningID" label="Rekening" :options="$rekening->pluck('Nama', 'RekeningID')" :selected="$b->RekeningID" />
                                            <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="$b->Urutan" />
                                            <x-form.select name="Diskon" label="Bisa Didiskon" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$b->Diskon" required />
                                            <x-form.select name="KenaDenda" label="Kena Denda Telat" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$b->KenaDenda" required />
                                            <x-form.select name="DipotongBeasiswa" label="Bisa Dipotong Beasiswa" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$b->DipotongBeasiswa" required />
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
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kategori biaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal show="createOpen" title="Tambah Kategori Biaya" max-width="max-w-lg">
        <form method="POST" action="{{ route('bipot-nama.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Nama" label="Nama Kategori" :value="old('Nama')" required placeholder="cth. SPP" />
                <x-form.input name="Singkatan" label="Singkatan" :value="old('Singkatan')" />
                <x-form.select name="TrxID" label="Jenis" :options="[1 => 'Tagihan (Charge)', -1 => 'Potongan (Diskon)']" :selected="old('TrxID', 1)" required />
                <x-form.select name="RekeningID" label="Rekening" :options="$rekening->pluck('Nama', 'RekeningID')" :selected="old('RekeningID')" />
                <x-form.input name="Urutan" label="Urutan Tampil" type="number" :value="old('Urutan', 0)" />
                <x-form.select name="Diskon" label="Bisa Didiskon" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('Diskon', 'N')" required />
                <x-form.select name="KenaDenda" label="Kena Denda Telat" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('KenaDenda', 'N')" required />
                <x-form.select name="DipotongBeasiswa" label="Bisa Dipotong Beasiswa" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="old('DipotongBeasiswa', 'N')" required />
            </div>
            <x-form.textarea name="Catatan" label="Catatan" :value="old('Catatan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection
