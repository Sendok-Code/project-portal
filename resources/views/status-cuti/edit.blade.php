@extends('layouts.admin')

@section('title', 'Proses Cuti: ' . ($ajuan->mahasiswa->Nama ?? $ajuan->MhswID) . ' - SIAKAD Admin')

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

@section('page-title', 'Proses Pengajuan Cuti')
@section('page-subtitle', ($ajuan->mahasiswa->Nama ?? $ajuan->MhswID) . ' · ' . $ajuan->MhswID . ' · Tahun ' . $ajuan->TahunID)

@section('page-actions')
<a href="{{ route('status-cuti.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status Lama</dt><dd class="font-body-md text-body-md">{{ $ajuan->statusLama->Nama ?? $ajuan->StatusMhswLama }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status Baru</dt><dd class="font-body-md text-body-md">{{ $ajuan->statusBaru->Nama ?? $ajuan->StatusMhswID }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tahun Akademik</dt><dd class="font-body-md text-body-md">{{ $ajuan->TahunID }}</dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-2xl">
        <form method="POST" action="{{ route('status-cuti.update', $ajuan) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="Tanggal" label="Tanggal SK" type="date" :value="old('Tanggal', now()->format('Y-m-d'))" required />
                <x-form.input name="SK" label="No. SK" :value="old('SK')" />
                <x-form.input name="Perihal" label="Perihal" :value="old('Perihal')" />
                <x-form.input name="Pejabat" label="Pejabat" :value="old('Pejabat')" />
                <x-form.input name="Jabatan" label="Jabatan" :value="old('Jabatan')" />
            </div>
            <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
            <p class="font-body-sm text-body-sm text-on-surface-variant">Memproses pengajuan ini akan mengubah status mahasiswa, mencatat riwayat proses status, dan membatalkan (NA) seluruh KRS mahasiswa pada tahun akademik ini.</p>
            <div class="flex justify-end gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Proses Pengajuan</button>
            </div>
        </form>
    </div>
@endsection
