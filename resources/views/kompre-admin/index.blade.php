@extends('layouts.admin')

@section('title', 'Administrasi Komprehensif - SIAKAD Admin')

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

@section('page-title', 'Administrasi Komprehensif')
@section('page-subtitle', number_format($kompre->total()) . ' pendaftaran komprehensif')

@section('page-actions')
<div class="flex items-center gap-3" x-data="{ cetakOpen: false }">
    <div class="relative">
        <button type="button" @click="cetakOpen = !cetakOpen" class="flex items-center gap-2 px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-lg">print</span>
            Cetak Laporan
        </button>
        <div x-show="cetakOpen" x-cloak @click.outside="cetakOpen = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg elevation-2 border border-outline-variant p-4 z-10 space-y-4">
            <form method="GET" action="{{ route('kompre-dokumen.jadwal-per-hari') }}" target="_blank" class="space-y-2">
                <label class="block font-label-sm text-label-sm text-on-surface-variant">Jadwal Ujian per Hari</label>
                <div class="flex gap-2">
                    <input type="date" name="Tanggal" required class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                    <button type="submit" class="px-3 py-1.5 bg-secondary text-white rounded-lg font-label-sm text-label-sm">Cetak</button>
                </div>
            </form>
            <form method="GET" action="{{ route('kompre-dokumen.formulir') }}" target="_blank" class="space-y-2">
                <label class="block font-label-sm text-label-sm text-on-surface-variant">Formulir Penilaian (Blanko)</label>
                <div class="flex gap-2">
                    <select name="ProdiID" required class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                        <option value="">Pilih Prodi...</option>
                        @foreach ($prodi as $p)
                            <option value="{{ $p->ProdiID }}">{{ $p->Nama }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 bg-secondary text-white rounded-lg font-label-sm text-label-sm">Cetak</button>
                </div>
            </form>
        </div>
    </div>
    <a href="{{ route('kompre-mata-uji.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Setup Komponen Ujian</a>
    <button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
        <span class="material-symbols-outlined text-lg">add</span>
        Daftarkan Mahasiswa
    </button>
</div>
@endsection

@section('content')
@if ($errors->any() && old('MhswID'))
    <div x-init="createOpen = true"></div>
@endif

<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Mata Kuliah</a>
    <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Jadwal</a>
    <a href="{{ route('jadwal-nilai.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Governance Nilai</a>
    <a href="{{ route('ujian.index', 'uts') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UTS</a>
    <a href="{{ route('ujian.index', 'uas') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UAS</a>
    <a href="{{ route('ta-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">TA/Skripsi</a>
    <a href="{{ route('kompre-admin.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Komprehensif</a>
    <a href="{{ route('praktek-kerja-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Praktek Kerja</a>
    <a href="{{ route('remedial.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Remedial</a>
</div>

<form method="GET" action="{{ route('kompre-admin.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
        <input type="text" name="TahunID" value="{{ request('TahunID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari (NIM)</label>
        <input type="text" name="q" value="{{ request('q') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal Ujian</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Koordinator</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Komponen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($kompre as $k)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $k->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ optional($k->TanggalUjian)->translatedFormat('d M Y') }} · {{ substr($k->JamMulai, 0, 5) }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->dosenKoordinator->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->komponen_count }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($k->Lulus === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus</span>
                            @elseif (filled($k->StatusLulusID))
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">Tidak Lulus</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('kompre-admin.edit', $k) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">edit_note</span>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pendaftaran Komprehensif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($kompre->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $kompre->links() }}</div>
    @endif
</div>

<x-modal show="createOpen" title="Daftarkan Mahasiswa - Komprehensif" max-width="max-w-2xl">
    <form method="POST" action="{{ route('kompre-admin.store') }}" class="space-y-4">
        @csrf
        <x-form.input name="MhswID" label="NIM Mahasiswa" :value="old('MhswID')" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="NoSK" label="No. SK Penguji" :value="old('NoSK')" />
            <x-form.input name="TanggalDaftar" label="Tanggal Daftar" type="date" :value="old('TanggalDaftar', now()->toDateString())" />
            <x-form.input name="TanggalUjian" label="Tanggal Ujian" type="date" :value="old('TanggalUjian')" required />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="JamMulai" label="Jam Mulai" type="time" :value="old('JamMulai')" required />
                <x-form.input name="JamSelesai" label="Jam Selesai" type="time" :value="old('JamSelesai')" required />
            </div>
            <x-form.select name="RuangID" label="Ruang" :options="$ruang->pluck('Nama', 'RuangID')" :selected="old('RuangID')" />
            <x-form.select name="DosenID" label="Dosen Koordinator" :options="$dosen->pluck('Nama', 'Login')" :selected="old('DosenID')" />
        </div>
        <x-form.textarea name="Keterangan" label="Keterangan" :value="old('Keterangan')" />
        <p class="font-body-sm text-body-sm text-on-surface-variant">Komponen ujian akan otomatis dibuat sesuai setup untuk prodi mahasiswa. Mahasiswa harus sudah mengambil KRS matakuliah Komprehensif.</p>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Pendaftaran</button>
        </div>
    </form>
</x-modal>
@endsection
