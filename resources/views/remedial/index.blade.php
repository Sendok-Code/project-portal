@extends('layouts.admin')

@section('title', 'Administrasi Remedial - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => true],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Administrasi Remedial')
@section('page-subtitle', number_format($jadwalRemedial->total()) . ' kelas remedial')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Buat Kelas Remedial
</button>
@endsection

@section('content')
@if ($errors->any() && old('MKID'))
    <div x-init="createOpen = true"></div>
@endif

<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Mata Kuliah</a>
    <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Jadwal</a>
    <a href="{{ route('jadwal-nilai.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Governance Nilai</a>
    <a href="{{ route('ujian.index', 'uts') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UTS</a>
    <a href="{{ route('ujian.index', 'uas') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UAS</a>
    <a href="{{ route('ta-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">TA/Skripsi</a>
    <a href="{{ route('kompre-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Komprehensif</a>
    <a href="{{ route('praktek-kerja-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Praktek Kerja</a>
    <a href="{{ route('remedial.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Remedial</a>
</div>

<form method="GET" action="{{ route('remedial.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
        <input type="text" name="TahunID" value="{{ request('TahunID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun / Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Peserta</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jadwalRemedial as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $r->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $r->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->TahunID }} · {{ $r->prodi->Nama ?? $r->ProdiID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->dosen->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $r->peserta_count }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($r->Final === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Final</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('remedial.edit', $r) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">edit_note</span>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada kelas remedial.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jadwalRemedial->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwalRemedial->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Buat Kelas Remedial" max-width="max-w-2xl">
    <form method="POST" action="{{ route('remedial.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.select name="MKID" label="Mata Kuliah" :options="$mataKuliah->mapWithKeys(fn ($m) => [$m->MKID => $m->MKKode . ' - ' . $m->Nama])" :selected="old('MKID')" required />
            <x-form.input name="TahunID" label="Tahun Akademik" :value="old('TahunID')" required placeholder="cth. 20261" />
            <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" required />
            <x-form.select name="DosenID" label="Dosen Pengampu" :options="$dosen->pluck('Nama', 'Login')" :selected="old('DosenID')" />
            <x-form.input name="TglMulai" label="Tanggal Mulai" type="date" :value="old('TglMulai')" />
            <x-form.input name="TglSelesai" label="Tanggal Selesai" type="date" :value="old('TglSelesai')" />
            <x-form.input name="TglUjian" label="Tanggal Ujian" type="date" :value="old('TglUjian')" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="JamMulaiUjian" label="Jam Mulai" type="time" :value="old('JamMulaiUjian')" />
                <x-form.input name="JamSelesaiUjian" label="Jam Selesai" type="time" :value="old('JamSelesaiUjian')" />
            </div>
            <x-form.select name="UjianRuangID" label="Ruang Ujian" :options="$ruang->pluck('Nama', 'RuangID')" :selected="old('UjianRuangID')" />
            <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="old('Kapasitas')" />
        </div>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Setelah kelas dibuat, Anda dapat mendaftarkan mahasiswa yang memiliki nilai tidak lulus (sesuai pengaturan "Bisa Remedial" pada skala nilai prodi) pada mata kuliah ini.</p>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
