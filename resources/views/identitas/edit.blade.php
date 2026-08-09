@extends('layouts.admin')

@section('title', 'Identitas Institusi - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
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

@section('page-title', 'Identitas Institusi')
@section('page-subtitle', 'Profil resmi universitas yang tampil di dokumen & portal')

@section('content')

    <form method="POST" action="{{ route('identitas.update') }}" class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant space-y-6 max-w-3xl">
        @csrf
        @method('PUT')

        <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Profil</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Nama" label="Nama Institusi" :value="old('Nama', $identitas->Nama)" required />
                <x-form.input name="Yayasan" label="Yayasan Penyelenggara" :value="old('Yayasan', $identitas->Yayasan)" />
                <x-form.input name="Pejabat" label="Nama Pimpinan (Rektor)" :value="old('Pejabat', $identitas->Pejabat)" />
                <x-form.input name="Jabatan" label="Jabatan Pimpinan" :value="old('Jabatan', $identitas->Jabatan)" />
                <x-form.input name="TglMulai" label="Tanggal Berdiri" type="date" :value="old('TglMulai', optional($identitas->TglMulai)->format('Y-m-d'))" />
                <x-form.input name="Logo" label="Path/URL Logo" :value="old('Logo', $identitas->Logo)" />
            </div>
        </div>

        <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Kontak & Alamat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Alamat1" label="Alamat Baris 1" :value="old('Alamat1', $identitas->Alamat1)" />
                <x-form.input name="Alamat2" label="Alamat Baris 2" :value="old('Alamat2', $identitas->Alamat2)" />
                <x-form.input name="Kota" label="Kota" :value="old('Kota', $identitas->Kota)" />
                <x-form.input name="KodePos" label="Kode Pos" :value="old('KodePos', $identitas->KodePos)" />
                <x-form.input name="Telepon" label="Telepon" :value="old('Telepon', $identitas->Telepon)" />
                <x-form.input name="Fax" label="Fax" :value="old('Fax', $identitas->Fax)" />
                <x-form.input name="Email" label="Email" type="email" :value="old('Email', $identitas->Email)" />
                <x-form.input name="Website" label="Website" :value="old('Website', $identitas->Website)" />
            </div>
        </div>

        <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Legalitas & Akreditasi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="NoAkreditasi" label="No. Akreditasi Institusi" :value="old('NoAkreditasi', $identitas->NoAkreditasi)" />
                <x-form.input name="NoAkta" label="No. Akta Pendirian" :value="old('NoAkta', $identitas->NoAkta)" />
                <x-form.input name="TglAkta" label="Tanggal Akta" type="date" :value="old('TglAkta', optional($identitas->TglAkta)->format('Y-m-d'))" />
                <x-form.input name="NoSah" label="No. SK Pengesahan" :value="old('NoSah', $identitas->NoSah)" />
                <x-form.input name="TglSah" label="Tanggal SK Pengesahan" type="date" :value="old('TglSah', optional($identitas->TglSah)->format('Y-m-d'))" />
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-outline-variant">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Identitas</button>
        </div>
    </form>
@endsection
