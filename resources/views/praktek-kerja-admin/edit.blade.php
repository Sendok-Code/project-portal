@extends('layouts.admin')

@section('title', 'Kelola Praktek Kerja: ' . ($praktekKerja->mahasiswa->Nama ?? $praktekKerja->MhswID) . ' - SIAKAD Admin')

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
    $dosenOptions = $dosen->pluck('Nama', 'Login');
@endphp

@section('page-title', $praktekKerja->mahasiswa->Nama ?? $praktekKerja->MhswID)
@section('page-subtitle', $praktekKerja->NamaPerusahaan)

@section('page-actions')
<div class="flex items-center gap-3">
    @if ($praktekKerja->Lulus !== 'Y')
        <form method="POST" action="{{ route('praktek-kerja-admin.destroy', $praktekKerja) }}" onsubmit="return confirm('Hapus pendaftaran Praktek Kerja ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg border border-error text-error font-label-sm text-label-sm hover:bg-error-container transition-colors">Hapus</button>
        </form>
    @endif
    <a href="{{ route('praktek-kerja-admin.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</div>
@endsection

@section('content')
@if ($praktekKerja->Lulus === 'Y')
    <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 mb-gutter font-body-sm text-body-sm">
        Praktek Kerja ini sudah dinyatakan <b>Lulus</b> dengan nilai <b>{{ $praktekKerja->GradeNilai }}</b>. Data tidak dapat diubah lagi.
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter mb-gutter">
    {{-- Registrasi, Perusahaan & Pembimbing --}}
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Registrasi &amp; Perusahaan</h3>
        <form method="POST" action="{{ route('praktek-kerja-admin.registrasi', $praktekKerja) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-form.select name="Status" label="Status Registrasi" :options="[0 => 'Menunggu Persetujuan', 1 => 'Disetujui', 2 => 'Ditolak']" :selected="$praktekKerja->Status" required :disabled="$praktekKerja->Lulus === 'Y'" />
            <x-form.input name="NamaPerusahaan" label="Nama Perusahaan/Instansi" :value="$praktekKerja->NamaPerusahaan" required :disabled="$praktekKerja->Lulus === 'Y'" />
            <x-form.textarea name="AlamatPerusahaan" label="Alamat Perusahaan" :value="$praktekKerja->AlamatPerusahaan" :disabled="$praktekKerja->Lulus === 'Y'" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="KotaPerusahaan" label="Kota" :value="$praktekKerja->KotaPerusahaan" :disabled="$praktekKerja->Lulus === 'Y'" />
                <x-form.input name="TeleponPerusahaan" label="Telepon" :value="$praktekKerja->TeleponPerusahaan" :disabled="$praktekKerja->Lulus === 'Y'" />
            </div>
            <x-form.input name="NamaPekerjaan" label="Bidang Kerja / Pekerjaan" :value="$praktekKerja->NamaPekerjaan" required :disabled="$praktekKerja->Lulus === 'Y'" />
            <x-form.textarea name="Deskripsi" label="Deskripsi Kegiatan" :value="$praktekKerja->Deskripsi" :disabled="$praktekKerja->Lulus === 'Y'" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="TglMulai" label="Tanggal Mulai" type="date" :value="$praktekKerja->TglMulai?->format('Y-m-d')" :disabled="$praktekKerja->Lulus === 'Y'" />
                <x-form.input name="TglSelesai" label="Tanggal Selesai" type="date" :value="$praktekKerja->TglSelesai?->format('Y-m-d')" :disabled="$praktekKerja->Lulus === 'Y'" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="Pembimbing1" label="Pembimbing 1" :options="$dosenOptions" :selected="$praktekKerja->Pembimbing1" :disabled="$praktekKerja->Lulus === 'Y'" />
                <x-form.select name="Pembimbing2" label="Pembimbing 2" :options="$dosenOptions" :selected="$praktekKerja->Pembimbing2" :disabled="$praktekKerja->Lulus === 'Y'" />
            </div>
            @unless ($praktekKerja->Lulus === 'Y')
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
                </div>
            @endunless
        </form>
    </div>

    {{-- Penilaian Akhir --}}
    @if ($praktekKerja->Lulus !== 'Y')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Penilaian Akhir</h3>
        <form method="POST" action="{{ route('praktek-kerja-admin.lulus', $praktekKerja) }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.select name="StatusLulusID" label="Status Kelulusan" :options="$statusLulus->pluck('Nama', 'StatusLulusID')" required />
            <x-form.select name="NilaiID" label="Nilai" :options="$nilai->mapWithKeys(fn ($n) => [$n->NilaiID => $n->Nama . ' (Bobot ' . $n->Bobot . ')'])" required />
            <x-form.textarea name="Keterangan" label="Keterangan" :value="$praktekKerja->Keterangan" />
            <p class="font-body-sm text-body-sm text-on-surface-variant">Menyimpan penilaian akan mengunci data ini dari perubahan lebih lanjut dan memperbarui nilai matakuliah Praktek Kerja pada transkrip mahasiswa.</p>
            <div class="flex justify-end gap-3 pt-2">
                <button type="submit" onclick="return confirm('Simpan nilai akhir? Data tidak dapat diubah setelah ini.');" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Nilai Akhir</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
