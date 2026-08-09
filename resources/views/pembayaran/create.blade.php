@extends('layouts.admin')

@section('title', 'Catat Pembayaran - SIAKAD Admin')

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

@section('page-title', 'Catat Pembayaran')
@section('page-subtitle', $mhsw->Nama . ' (' . $mhsw->MhswID . ') · Tahun Akademik ' . $tahunId)

@section('page-actions')
<a href="{{ route('pembayaran.index', ['MhswID' => $mhsw->MhswID]) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
@if ($tagihanBelumLunas->isEmpty())
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant text-center">
        <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada tagihan yang belum lunas untuk mahasiswa ini pada tahun akademik {{ $tahunId }}.</p>
    </div>
@else
    <form method="POST" action="{{ route('pembayaran.store') }}" class="space-y-gutter" x-data="{ total: 0 }">
        @csrf
        <input type="hidden" name="MhswID" value="{{ $mhsw->MhswID }}">
        <input type="hidden" name="TahunID" value="{{ $tahunId }}">

        <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail Pembayaran</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="RekeningID" label="Rekening/Kode Bank" :value="old('RekeningID')" required />
                <x-form.input name="Bank" label="Nama Bank" :value="old('Bank')" />
                <x-form.input name="BuktiSetoran" label="No. Bukti Setoran" :value="old('BuktiSetoran')" />
                <x-form.input name="Tanggal" label="Tanggal Bayar" type="date" :value="old('Tanggal', now()->format('Y-m-d'))" required />
            </div>
            <div class="mt-4">
                <x-form.input name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            </div>
        </div>

        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Alokasi ke Tagihan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Komponen</th>
                            <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Sisa Tagihan</th>
                            <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($tagihanBelumLunas as $t)
                            @php($sisa = ($t->Jumlah * $t->Besar) - $t->Dibayar)
                            <tr>
                                <td class="py-3 px-6 font-label-md text-label-md">{{ $t->bipotNama->Nama ?? '-' }}</td>
                                <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($sisa, 0, ',', '.') }}</td>
                                <td class="py-3 px-6 text-right">
                                    <input
                                        type="number"
                                        name="alokasi[{{ $t->BIPOTMhswID }}]"
                                        min="0"
                                        max="{{ $sisa }}"
                                        placeholder="0"
                                        x-on:input="total = Array.from(document.querySelectorAll('[name^=alokasi]')).reduce((sum, el) => sum + (parseInt(el.value) || 0), 0)"
                                        class="w-40 px-3 py-1.5 border border-outline-variant rounded-lg text-right font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-surface-container-low">
                            <td colspan="2" class="py-3 px-6 font-label-md text-label-md text-right">Total Pembayaran</td>
                            <td class="py-3 px-6 text-right font-label-md text-label-md" x-text="'Rp' + total.toLocaleString('id-ID')"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('pembayaran.index', ['MhswID' => $mhsw->MhswID]) }}" class="px-6 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Pembayaran</button>
        </div>
    </form>
@endif
@endsection
