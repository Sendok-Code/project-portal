@extends('layouts.admin')

@section('title', 'Tagihan ' . $mhsw->Nama . ' - SIAKAD Admin')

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

@section('page-title', 'Tagihan: ' . $mhsw->Nama)
@section('page-subtitle', $mhsw->MhswID . ' · Tahun Akademik ' . $tahunId)

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Tagihan
</button>
@endsection

@section('content')
@if ($errors->has('BIPOTNamaID') || $errors->has('Besar'))
    <div x-init="createOpen = true"></div>
@endif

    @if ($khs)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter mb-gutter">
            <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
                <p class="font-body-sm text-body-sm text-on-surface-variant">Total Tagihan</p>
                <div class="text-2xl font-bold text-on-surface mt-1">Rp{{ number_format($khs->Biaya, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
                <p class="font-body-sm text-body-sm text-on-surface-variant">Sudah Dibayar</p>
                <div class="text-2xl font-bold text-green-700 mt-1">Rp{{ number_format($khs->Bayar, 0, ',', '.') }}</div>
            </div>
            <div class="bg-primary-container rounded-xl p-card-padding text-white elevation-1">
                <p class="font-body-sm text-body-sm text-on-primary-container">Sisa Tagihan</p>
                <div class="text-2xl font-bold mt-1">Rp{{ number_format(max(0, $khs->Biaya - $khs->Bayar), 0, ',', '.') }}</div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Komponen Biaya</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah Tagihan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Dibayar</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Sisa</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($tagihan as $t)
                        <tr>
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $t->bipotNama->Nama ?? '-' }}</div>
                                @if ($t->TrxID == -1)
                                    <span class="text-xs text-green-700">(Potongan)</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($t->Jumlah * $t->Besar, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right font-body-sm text-body-sm text-on-surface-variant">Rp{{ number_format($t->Dibayar, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($t->sisa, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-right">
                                <form method="POST" action="{{ route('tagihan.destroy', $t) }}" onsubmit="return confirm('Batalkan tagihan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Batalkan">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada tagihan untuk tahun akademik ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-data="{ cicilanOpen: {{ $errors->hasAny(['Judul', 'DariTanggal', 'SampaiTanggal']) ? 'true' : 'false' }} }">
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mt-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest flex items-center justify-between">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Jadwal Cicilan</h3>
            <button type="button" @click="cicilanOpen = true" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Tambah Cicilan</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Periode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($cicilan as $c)
                        <tr>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $c->Urutan }}. {{ $c->Judul }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $c->DariTanggal->format('d M Y') }} &ndash; {{ $c->SampaiTanggal->format('d M Y') }}</td>
                            <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($c->Jumlah, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($c->SudahDibayar === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lunas</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                @if ($c->SudahDibayar !== 'Y')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('cicilan.lunas', $c) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Tandai Lunas</button>
                                        </form>
                                        <form method="POST" action="{{ route('cicilan.destroy', $c) }}" onsubmit="return confirm('Hapus cicilan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                                <span class="material-symbols-outlined text-lg">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada jadwal cicilan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal show="cicilanOpen" title="Tambah Cicilan" max-width="max-w-lg">
        <form method="POST" action="{{ route('cicilan.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="MhswID" value="{{ $mhsw->MhswID }}">
            <input type="hidden" name="TahunID" value="{{ $tahunId }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Urutan" label="Cicilan Ke-" type="number" :value="old('Urutan', $cicilan->count() + 1)" required />
                <x-form.input name="Jumlah" label="Jumlah (Rp)" type="number" :value="old('Jumlah')" required />
                <x-form.input name="DariTanggal" label="Dari Tanggal" type="date" :value="old('DariTanggal')" required />
                <x-form.input name="SampaiTanggal" label="Sampai Tanggal" type="date" :value="old('SampaiTanggal')" required />
            </div>
            <x-form.input name="Judul" label="Judul" :value="old('Judul')" required placeholder="cth. Cicilan I" />
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="cicilanOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Cicilan</button>
            </div>
        </form>
    </x-modal>
    </div>

    <x-modal show="createOpen" title="Tambah Tagihan" max-width="max-w-lg">
        <form method="POST" action="{{ route('tagihan.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="MhswID" value="{{ $mhsw->MhswID }}">
            <input type="hidden" name="TahunID" value="{{ $tahunId }}">
            <x-form.select name="BIPOTNamaID" label="Komponen Biaya" :options="$bipotNama->pluck('Nama', 'BIPOTNamaID')" :selected="old('BIPOTNamaID')" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="TrxID" label="Jenis" :options="[1 => 'Tagihan', -1 => 'Potongan']" :selected="old('TrxID', 1)" required />
                <x-form.input name="Jumlah" label="Jumlah (Kali)" type="number" :value="old('Jumlah', 1)" required />
                <x-form.input name="Besar" label="Nominal per Satuan (Rp)" type="number" :value="old('Besar')" required />
            </div>
            <x-form.input name="Catatan" label="Catatan" :value="old('Catatan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Tagihan</button>
            </div>
        </form>
    </x-modal>
@endsection
