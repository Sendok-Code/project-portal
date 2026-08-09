@extends('layouts.admin')

@section('title', 'Cari Tagihan Mahasiswa - SIAKAD Admin')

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

@section('page-title', 'Tagihan Mahasiswa')
@section('page-subtitle', 'Cari mahasiswa dan tahun akademik untuk melihat/mengelola tagihan')

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-lg">
    <form method="GET" action="{{ route('tagihan.index') }}" class="space-y-4">
        <div>
            <label for="MhswID" class="block font-label-md text-label-md text-on-surface mb-1.5">NIM Mahasiswa</label>
            <input type="text" name="MhswID" id="MhswID" required class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none" placeholder="Contoh: 2023010001">
        </div>
        <div>
            <label for="TahunID" class="block font-label-md text-label-md text-on-surface mb-1.5">Tahun Akademik</label>
            <input type="text" name="TahunID" id="TahunID" required class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none" placeholder="Contoh: 20261">
        </div>
        <button type="submit" class="w-full py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity">Cari Tagihan</button>
    </form>
</div>
@endsection
