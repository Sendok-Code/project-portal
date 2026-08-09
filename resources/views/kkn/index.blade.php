@extends('layouts.admin')

@section('title', 'KKN - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kuliah Kerja Nyata (KKN)')
@section('page-subtitle', 'Pendaftaran lokasi & dosen pembimbing lapangan')

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Pendaftaran Saya</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Lokasi Nagari</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">DPL</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai Akhir</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kkn as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $k->TahunID }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->lokasiNagari->Nama ?? $k->Nagari ?: '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->DPL ?: '-' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->NilaiAkhir ?: '-' }}</td>
                            <td class="py-3 px-6 text-right">
                                @if (! $k->nilai_masuk)
                                    <form method="POST" action="{{ route('kkn.destroy', $k) }}" onsubmit="return confirm('Batalkan pendaftaran KKN ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Batalkan">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Anda belum terdaftar KKN.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($kkn->isEmpty())
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Daftar KKN Baru</h3>
            </div>
            <form method="POST" action="{{ route('kkn.store') }}" class="p-card-padding space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" required />
                    <x-form.select name="NagariID" label="Lokasi Nagari" :options="$nagariTersedia->mapWithKeys(fn ($n) => [$n->NagariID => $n->Nama . ($n->dosen ? ' — DPL: '.$n->dosen->Nama : '')])" :selected="old('NagariID')" required />
                    <x-form.select name="UkuranJaket" label="Ukuran Jaket" :options="['M'=>'M','L'=>'L','XL'=>'XL','XXL'=>'XXL','XXXL'=>'XXXL']" :selected="old('UkuranJaket')" required />
                    <x-form.input name="NoKTP" label="No. KTP" :value="old('NoKTP')" />
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Daftar KKN</button>
                </div>
            </form>
        </div>
    @endif
@endsection
