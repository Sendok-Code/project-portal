@extends('layouts.admin')

@section('title', 'Keskul: ' . ($mahasiswa->Nama ?? $mhswId) . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => true],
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

@section('page-title', $mahasiswa->Nama ?? $mhswId)
@section('page-subtitle', 'Total Poin Disetujui: ' . $totalDisetujui)

@section('page-actions')
<a href="{{ route('keskul-admin.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kegiatan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Poin</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKPI</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($xkul as $k)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ prosesOpen: false }">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $k->kes_kegiatan }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->kes_lokasi }} · {{ $k->kes_pelaksana }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                            {{ $k->unsur->Nama ?? '-' }}<br>
                            <span class="text-xs">{{ $k->butir->Nama ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->kes_nilai }}</td>
                        <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ (int) $k->SKPI === 1 ? 'Ya' : 'Tidak' }}</td>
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
                            <button type="button" @click="prosesOpen = true" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Proses</button>

                            <x-modal show="prosesOpen" title="Proses Kegiatan: {{ $k->kes_kegiatan }}" max-width="max-w-lg">
                                <form method="POST" action="{{ route('keskul-admin.process', $k) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-form.input name="kes_kegiatan" label="Nama Kegiatan" :value="$k->kes_kegiatan" required />
                                    <div class="grid grid-cols-2 gap-4">
                                        <x-form.input name="kes_lokasi" label="Lokasi" :value="$k->kes_lokasi" required />
                                        <x-form.input name="kes_pelaksana" label="Penyelenggara" :value="$k->kes_pelaksana" required />
                                    </div>
                                    <x-form.select name="SKPI" label="Tampil di SKPI?" :options="[0 => 'Tidak', 1 => 'Ya']" :selected="(int) $k->SKPI" required />
                                    <x-form.select name="kes_status" label="Tindakan" :options="[1 => 'Setujui', 2 => 'Tolak']" :selected="(int) $k->kes_status === 2 ? 2 : 1" required />
                                    <x-form.textarea name="kes_alasan" label="Alasan (wajib jika ditolak)" :value="$k->kes_alasan" />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="prosesOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
