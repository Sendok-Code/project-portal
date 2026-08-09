@extends('layouts.admin')

@section('title', 'Kelola Alumni: ' . ($alumni->mahasiswa->Nama ?? $alumni->MhswID) . ' - SIAKAD Admin')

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

@section('page-title', ($alumni->mahasiswa->Nama ?? $alumni->MhswID) . ' ' . $alumni->Gelar)
@section('page-subtitle', $alumni->mahasiswa->prodi->Nama ?? '-')

@section('page-actions')
<a href="{{ route('alumni.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Profil &amp; Kontak</h3>
        <form method="POST" action="{{ route('alumni.update', $alumni) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-form.textarea name="Alamat" label="Alamat" :value="$alumni->Alamat" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="Kota" label="Kota" :value="$alumni->Kota" />
                <x-form.input name="KodePos" label="Kode Pos" :value="$alumni->KodePos" />
                <x-form.input name="Propinsi" label="Propinsi" :value="$alumni->Propinsi" />
                <x-form.input name="Negara" label="Negara" :value="$alumni->Negara" />
                <x-form.input name="Telepon" label="Telepon" :value="$alumni->Telepon" />
                <x-form.input name="Handphone" label="Handphone" :value="$alumni->Handphone" />
            </div>
            <x-form.input name="Email" label="Email" type="email" :value="$alumni->Email" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="SudahBekerja" label="Status Bekerja" :options="['Y' => 'Sudah Bekerja', 'N' => 'Belum Bekerja']" :selected="$alumni->SudahBekerja" required />
                <x-form.input name="MasaTungguKerja" label="Masa Tunggu Kerja (bulan)" type="number" :value="$alumni->MasaTungguKerja" />
            </div>
            <x-form.input name="GajiPertama" label="Gaji Pertama (Rp)" type="number" :value="$alumni->GajiPertama" />
            <x-form.textarea name="DeskripsiSingkat" label="Deskripsi Singkat" :value="$alumni->DeskripsiSingkat" />
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden self-start">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Pekerjaan ({{ $alumni->pekerjaan->count() }})</h3>
        </div>
        <ul class="divide-y divide-outline-variant">
            @forelse ($alumni->pekerjaan as $k)
                <li class="p-card-padding flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label-md text-label-md">{{ $k->Nama }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->Jabatan ?: '-' }} · {{ $k->Kota ?: '-' }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ optional($k->MulaiKerja)->translatedFormat('M Y') ?? '-' }} &ndash; {{ $k->KeluarKerja && $k->KeluarKerja->year > 1970 ? $k->KeluarKerja->translatedFormat('M Y') : 'Sekarang' }}</p>
                    </div>
                    <form method="POST" action="{{ route('alumni.kerja.destroy', $k) }}" onsubmit="return confirm('Hapus riwayat pekerjaan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-error text-xs">Hapus</button>
                    </form>
                </li>
            @empty
                <li class="p-card-padding text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat pekerjaan.</li>
            @endforelse
        </ul>
        <form method="POST" action="{{ route('alumni.kerja.store', $alumni) }}" class="p-card-padding border-t border-outline-variant space-y-4 bg-surface-container-lowest">
            @csrf
            <p class="font-label-md text-label-md text-on-surface">Tambah Riwayat Pekerjaan</p>
            <x-form.input name="Nama" label="Nama Perusahaan" required />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="Jabatan" label="Jabatan" />
                <x-form.input name="Kota" label="Kota" />
                <x-form.input name="MulaiKerja" label="Mulai Kerja" type="date" />
                <x-form.input name="KeluarKerja" label="Keluar Kerja" type="date" />
                <x-form.input name="GajiPertama" label="Gaji (Rp)" type="number" />
                <x-form.select name="StatusKerja" label="Status" :options="['K' => 'Kontrak', 'T' => 'Tetap', 'N' => 'Tidak Diketahui']" :selected="'N'" required />
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection
