@extends('layouts.admin')

@section('title', 'Periode PMB - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => true],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Periode PMB')
@section('page-subtitle', number_format($pmbPeriod->total()) . ' periode penerimaan')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Periode
</button>
@endsection

@section('content')
@if ($errors->any() && old('PMBPeriodID'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
        <a href="{{ route('aplikan.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Aplikan</a>
        <a href="{{ route('pmb.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Kandidat PMB</a>
        <a href="{{ route('pmbperiod.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Periode</a>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode &amp; Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pendaftaran</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Pendaftar</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($pmbPeriod as $p)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('pmbperiod.show', $p) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $p->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $p->PMBPeriodID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ optional($p->TglMulai)->translatedFormat('d M Y') ?? '-' }} – {{ optional($p->TglSelesai)->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $p->pmb_count }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('pmbperiod.destroy', $p) }}" onsubmit="return confirm('Nonaktifkan periode {{ $p->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Periode: {{ $p->Nama }}" max-width="max-w-xl">
                                    <form method="POST" action="{{ route('pmbperiod.update', $p) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <x-form.input name="Nama" label="Nama Periode" :value="$p->Nama" required />
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="TglMulai" label="Tgl Mulai Pendaftaran" type="date" :value="optional($p->TglMulai)->format('Y-m-d')" />
                                            <x-form.input name="TglSelesai" label="Tgl Selesai Pendaftaran" type="date" :value="optional($p->TglSelesai)->format('Y-m-d')" />
                                            <x-form.input name="UjianMulai" label="Tgl Mulai Ujian" type="date" :value="optional($p->UjianMulai)->format('Y-m-d')" />
                                            <x-form.input name="UjianSelesai" label="Tgl Selesai Ujian" type="date" :value="optional($p->UjianSelesai)->format('Y-m-d')" />
                                            <x-form.input name="BayarMulai" label="Tgl Mulai Bayar" type="date" :value="optional($p->BayarMulai)->format('Y-m-d')" />
                                            <x-form.input name="BayarSelesai" label="Tgl Selesai Bayar" type="date" :value="optional($p->BayarSelesai)->format('Y-m-d')" />
                                            <x-form.input name="TglMulaiKuliah" label="Tgl Mulai Kuliah" type="date" :value="optional($p->TglMulaiKuliah)->format('Y-m-d')" />
                                            <x-form.input name="BiayaTesKesehatan" label="Biaya Tes Kesehatan" type="number" :value="$p->BiayaTesKesehatan" />
                                        </div>
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada periode PMB.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pmbPeriod->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $pmbPeriod->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Periode PMB" max-width="max-w-xl">
        <form method="POST" action="{{ route('pmbperiod.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="PMBPeriodID" label="Kode Periode" :value="old('PMBPeriodID')" required />
                <x-form.input name="Nama" label="Nama Periode" :value="old('Nama')" required />
                <x-form.input name="Tahun" label="Tahun" type="number" :value="old('Tahun', date('Y'))" required />
                <x-form.input name="FormatNoPMB" label="Format Nomor PMB" :value="old('FormatNoPMB', 'PMB-%05d')" required />
                <x-form.input name="TglMulai" label="Tgl Mulai Pendaftaran" type="date" :value="old('TglMulai')" />
                <x-form.input name="TglSelesai" label="Tgl Selesai Pendaftaran" type="date" :value="old('TglSelesai')" />
                <x-form.input name="UjianMulai" label="Tgl Mulai Ujian" type="date" :value="old('UjianMulai')" />
                <x-form.input name="UjianSelesai" label="Tgl Selesai Ujian" type="date" :value="old('UjianSelesai')" />
                <x-form.input name="BayarMulai" label="Tgl Mulai Bayar" type="date" :value="old('BayarMulai')" />
                <x-form.input name="BayarSelesai" label="Tgl Selesai Bayar" type="date" :value="old('BayarSelesai')" />
                <x-form.input name="TglMulaiKuliah" label="Tgl Mulai Kuliah" type="date" :value="old('TglMulaiKuliah')" />
                <x-form.input name="BiayaTesKesehatan" label="Biaya Tes Kesehatan" type="number" :value="old('BiayaTesKesehatan', 0)" />
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Periode</button>
            </div>
        </form>
    </x-modal>
@endsection
