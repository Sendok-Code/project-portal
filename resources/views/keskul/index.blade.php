@extends('layouts.admin')

@section('title', 'Keskul - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kegiatan Ko-Kurikuler (Keskul)')
@section('page-subtitle', 'Ajukan kegiatan dan pantau poin keskul Anda')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter mb-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <p class="font-body-sm text-body-sm text-on-surface-variant">Poin Disetujui</p>
        <div class="text-2xl font-bold text-green-700 mt-1">{{ $totalDisetujui }}</div>
    </div>
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <p class="font-body-sm text-body-sm text-on-surface-variant">Poin Menunggu Proses</p>
        <div class="text-2xl font-bold text-amber-700 mt-1">{{ $totalProses }}</div>
    </div>
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <p class="font-body-sm text-body-sm text-on-surface-variant">Poin Ditolak</p>
        <div class="text-2xl font-bold text-red-700 mt-1">{{ $totalDitolak }}</div>
    </div>
</div>

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter"
     x-data="{
        catalog: {{ Js::from($unsur) }},
        u: '', su: '', ssu: '', b: '',
        get subUnsurOpts() { return (this.catalog.find(x => x.UnsurID == this.u)?.sub_unsur) || []; },
        get subSubUnsurOpts() { return (this.subUnsurOpts.find(x => x.SubUnsurID == this.su)?.sub_sub_unsur) || []; },
        get butirOpts() { return (this.subSubUnsurOpts.find(x => x.SubSubUnsurID == this.ssu)?.butir) || []; },
     }">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Ajukan Kegiatan Baru</h3>
    <form method="POST" action="{{ route('keskul.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-1.5">Unsur <span class="text-error">*</span></label>
                <select name="kes_unsur" x-model="u" @change="su = ''; ssu = ''; b = ''" required class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                    <option value="">Pilih...</option>
                    <template x-for="item in catalog" :key="item.UnsurID">
                        <option :value="item.UnsurID" x-text="item.Nama"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-1.5">Sub-Unsur <span class="text-error">*</span></label>
                <select name="kes_subunsur" x-model="su" @change="ssu = ''; b = ''" required :disabled="!u" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white disabled:bg-surface-container-low">
                    <option value="">Pilih...</option>
                    <template x-for="item in subUnsurOpts" :key="item.SubUnsurID">
                        <option :value="item.SubUnsurID" x-text="item.Nama"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-1.5">Sub-Sub-Unsur <span class="text-error">*</span></label>
                <select name="kes_subsubunsur" x-model="ssu" @change="b = ''" required :disabled="!su" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white disabled:bg-surface-container-low">
                    <option value="">Pilih...</option>
                    <template x-for="item in subSubUnsurOpts" :key="item.SubSubUnsurID">
                        <option :value="item.SubSubUnsurID" x-text="item.Nama"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-1.5">Butir (Nilai Poin) <span class="text-error">*</span></label>
                <select name="kes_butir" x-model="b" required :disabled="!ssu" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white disabled:bg-surface-container-low">
                    <option value="">Pilih...</option>
                    <template x-for="item in butirOpts" :key="item.ButirID">
                        <option :value="item.ButirID" x-text="item.Nama + ' (' + item.Nilai + ' poin)'"></option>
                    </template>
                </select>
            </div>
        </div>
        <x-form.input name="kes_kegiatan" label="Nama Kegiatan" :value="old('kes_kegiatan')" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="kes_lokasi" label="Lokasi" :value="old('kes_lokasi')" required />
            <x-form.input name="kes_pelaksana" label="Penyelenggara" :value="old('kes_pelaksana')" required />
            <x-form.input name="kes_mulai" label="Tanggal Mulai" type="date" :value="old('kes_mulai')" required />
            <x-form.input name="kes_selesai" label="Tanggal Selesai" type="date" :value="old('kes_selesai')" required />
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Ajukan Kegiatan</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Pengajuan ({{ $xkul->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kegiatan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Poin</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($xkul as $k)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $k->kes_kegiatan }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->kes_lokasi }} · {{ optional($k->kes_mulai)->translatedFormat('d M Y') }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->unsur->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->kes_nilai }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ((int) $k->kes_status === 1)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Disetujui</span>
                            @elseif ((int) $k->kes_status === 2)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Ditolak</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            @if ((int) $k->kes_status === 0)
                                <form method="POST" action="{{ route('keskul.destroy', $k) }}" onsubmit="return confirm('Hapus pengajuan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error text-xs">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
