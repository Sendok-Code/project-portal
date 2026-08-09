@extends('layouts.admin')

@section('title', 'Generate Tagihan Massal - SIAKAD Admin')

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

@section('page-title', 'Generate Tagihan Massal')
@section('page-subtitle', 'Buat tagihan otomatis untuk seluruh mahasiswa aktif di suatu prodi/tahun')

@section('page-actions')
<a href="{{ route('bipot.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-xl">
    <form method="POST" action="{{ route('tagihan.generate') }}" class="space-y-4">
        @csrf
        <x-form.select name="TahunID" label="Tahun Akademik" :options="$tahun->pluck('TahunID', 'TahunID')" :selected="old('TahunID')" required />
        <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
        <x-form.select name="BIPOTID" label="Skema Biaya" :options="$bipot->mapWithKeys(fn ($b) => [$b->BIPOTID => $b->Nama . ' (' . $b->Tahun . ')'])" :selected="old('BIPOTID')" required />
        <div class="rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
            Sistem akan membuat tagihan untuk setiap mahasiswa yang terdaftar (punya KHS) pada tahun &amp; prodi terpilih, berdasarkan komponen biaya pada skema yang ditandai "Ikut Generate Otomatis". Tagihan yang sudah pernah dibuat untuk kombinasi mahasiswa+komponen yang sama tidak akan diduplikasi.
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" onclick="return confirm('Jalankan generate tagihan massal? Proses ini akan membuat banyak baris tagihan sekaligus.');" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Jalankan Generate</button>
        </div>
    </form>
</div>
@endsection
