@extends('layouts.admin')

@section('title', 'Proses Mahasiswa Baru: ' . ($pmb->Nama ?? $pmb->PMBID) . ' - SIAKAD Admin')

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

@section('page-title', 'Proses Mahasiswa Baru')
@section('page-subtitle', ($pmb->Nama ?? '-') . ' · ' . $pmb->PMBID)

@section('page-actions')
<a href="{{ route('pmb.show', $pmb) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program Studi</dt><dd class="font-body-md text-body-md">{{ $pmb->prodi->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program</dt><dd class="font-body-md text-body-md">{{ $pmb->program->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status Kelulusan Ujian</dt>
                <dd class="font-body-md text-body-md">
                    @if ($pmb->LulusUjian === 'Y')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Belum Lulus</span>
                    @endif
                </dd>
            </div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">NIM</dt><dd class="font-body-md text-body-md">{{ $pmb->MhswID ?: '-' }}</dd></div>
        </dl>
    </div>

    @if ($pmb->LulusUjian !== 'Y')
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding text-center">
            <p class="font-body-md text-body-md text-on-surface-variant">Calon mahasiswa ini belum dinyatakan lulus ujian PMB, sehingga belum dapat diproses menjadi mahasiswa.</p>
        </div>
    @elseif ($pmb->mahasiswa)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
            <p class="font-body-md text-body-md mb-4">Calon mahasiswa ini telah diproses menjadi mahasiswa dengan NIM <b>{{ $pmb->MhswID }}</b>.</p>
            <div class="flex gap-3">
                <a href="{{ route('mahasiswa.show', $pmb->mahasiswa) }}" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Lihat Data Mahasiswa</a>
                <a href="{{ route('ktm.show', $pmb->mahasiswa) }}" target="_blank" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Cetak KTM</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
            <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
                Portal akan membuatkan NIM, menyalin data biodata ke data mahasiswa, dan membuat data akademik semester 1 secara otomatis.
            </div>
            <form method="POST" action="{{ route('mahasiswa-baru.store', $pmb) }}" class="space-y-4">
                @csrf
                <x-form.select name="TahunID" label="Tahun Akademik" :options="$tahun->pluck('Nama', 'TahunID')" :selected="old('TahunID')" required />
                <x-form.select name="BIPOTID" label="Skema Biaya (BIPOT) — opsional, untuk membuat tagihan awal" :options="$bipot->pluck('Nama', 'BIPOTID')" :selected="old('BIPOTID')" />
                <div class="flex justify-end gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Proses NIM</button>
                </div>
            </form>
        </div>
    @endif
@endsection
