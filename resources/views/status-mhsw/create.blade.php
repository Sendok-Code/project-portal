@extends('layouts.admin')

@section('title', 'Ubah Status Mahasiswa - SIAKAD Admin')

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

@section('page-title', 'Formulir Perubahan Status Mahasiswa')
@section('page-subtitle', 'Perubahan status di luar cuti akademik (aktif, nonaktif, DO, keluar, lulus, dsb.)')

@section('page-actions')
<a href="{{ route('status-mhsw.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-2xl">
    <form method="POST" action="{{ route('status-mhsw.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="MhswID" label="NIM Mahasiswa" :value="old('MhswID')" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.select name="StatusMhswID" label="Status Baru" :options="$statusMhsw->pluck('Nama', 'StatusMhswID')" :selected="old('StatusMhswID')" required />
            <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" required />
            <x-form.input name="Tanggal" label="Tanggal SK" type="date" :value="old('Tanggal', now()->format('Y-m-d'))" required />
            <x-form.input name="SK" label="No. SK" :value="old('SK')" />
            <x-form.input name="Perihal" label="Perihal" :value="old('Perihal')" />
            <x-form.input name="Pejabat" label="Pejabat" :value="old('Pejabat')" />
            <x-form.input name="Jabatan" label="Jabatan" :value="old('Jabatan')" />
        </div>
        <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
        <p class="font-body-sm text-body-sm text-on-surface-variant">Cuti akademik ditangani melalui menu tersendiri (pengajuan online oleh mahasiswa). Formulir ini untuk perubahan status lain seperti aktif kembali, nonaktif, dropout (DO), keluar, atau lulus.</p>
        <div class="flex justify-end gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan Status</button>
        </div>
    </form>
</div>
@endsection
