@extends('layouts.admin')

@section('title', ($pmb->Nama ?? $pmb->PMBID) . ' - SIAKAD Admin')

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

@section('page-title', $pmb->Nama ?? $pmb->PMBID)
@section('page-subtitle', $pmb->PMBID . ' · ' . ($pmb->prodi->Nama ?? '-'))

@section('page-actions')
@if ($pmb->LulusUjian === 'Y')
    <a href="{{ route('mahasiswa-baru.edit', $pmb) }}" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
        <span class="material-symbols-outlined text-lg">badge</span>
        {{ $pmb->mahasiswa ? 'Lihat Proses Mahasiswa Baru' : 'Proses Mahasiswa Baru' }}
    </a>
@endif
<a href="{{ route('pmb.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div x-data="{ examOpen: {{ $errors->any() ? 'true' : 'false' }} }">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <div class="lg:col-span-2 bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Biodata</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program Studi</dt><dd class="font-body-md text-body-md">{{ $pmb->prodi->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program</dt><dd class="font-body-md text-body-md">{{ $pmb->program->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Periode PMB</dt><dd class="font-body-md text-body-md">{{ $pmb->pmbPeriod->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jalur Masuk</dt><dd class="font-body-md text-body-md">{{ $pmb->jalurMasuk->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $pmb->Email ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Handphone</dt><dd class="font-body-md text-body-md">{{ $pmb->Handphone ?? '-' }}</dd></div>
            </dl>

            @if ($pmb->mahasiswa)
                <div class="mt-6 pt-6 border-t border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface mb-2">Sudah menjadi mahasiswa aktif</h4>
                    <a href="{{ route('mahasiswa.show', $pmb->mahasiswa) }}" class="text-secondary font-label-md text-label-md hover:underline inline-flex items-center gap-1">
                        Lihat data mahasiswa {{ $pmb->mahasiswa->MhswID }} <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="space-y-gutter">
            <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">Ujian &amp; UKT</h3>
                    <button type="button" @click="examOpen = true" class="text-secondary font-label-sm text-label-sm hover:underline">Ubah</button>
                </div>
                <dl class="space-y-2">
                    <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Nilai Ujian</dt><dd class="font-label-md text-label-md">{{ $pmb->NilaiUjianTotal ?: '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Status Ujian</dt><dd class="font-label-md text-label-md">{{ $pmb->LulusUjian === 'Y' ? 'Lulus' : 'Belum Lulus' }}</dd></div>
                    <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Golongan UKT</dt><dd class="font-label-md text-label-md">{{ $pmb->ukt_verified_group ?: '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Nominal UKT</dt><dd class="font-label-md text-label-md">{{ $pmb->ukt_verified_amount ? 'Rp'.number_format($pmb->ukt_verified_amount, 0, ',', '.') : '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="font-body-sm text-body-sm text-on-surface-variant">Status Verifikasi UKT</dt><dd class="font-label-md text-label-md">{{ $pmb->ukt_verified_status }}</dd></div>
                </dl>
            </div>
        </div>
    </div>

    <x-modal show="examOpen" title="Update Nilai Ujian &amp; UKT" max-width="max-w-lg">
        <form method="POST" action="{{ route('pmb.update', $pmb) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="NilaiUjianTotal" label="Nilai Ujian" type="number" step="0.01" :value="$pmb->NilaiUjianTotal" />
                <x-form.select name="LulusUjian" label="Status Ujian" :options="['Y' => 'Lulus', 'N' => 'Belum Lulus']" :selected="$pmb->LulusUjian" required />
                <x-form.input name="ukt_verified_group" label="Golongan UKT" :value="$pmb->ukt_verified_group" />
                <x-form.input name="ukt_verified_amount" label="Nominal UKT (Rp)" type="number" :value="$pmb->ukt_verified_amount" />
                <x-form.select name="ukt_verified_status" label="Status Verifikasi UKT" :options="['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak']" :selected="$pmb->ukt_verified_status" required />
                <x-form.select name="SyaratLengkap" label="Berkas Lengkap" :options="['Y' => 'Ya', 'N' => 'Belum']" :selected="$pmb->SyaratLengkap" required />
            </div>
            <x-form.input name="ukt_note" label="Catatan UKT" :value="$pmb->ukt_note" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="examOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </x-modal>
</div>
@endsection
