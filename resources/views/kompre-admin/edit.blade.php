@extends('layouts.admin')

@section('title', 'Kelola Komprehensif: ' . ($kompre->mahasiswa->Nama ?? $kompre->MhswID) . ' - SIAKAD Admin')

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

@section('page-title', $kompre->mahasiswa->Nama ?? $kompre->MhswID)
@section('page-subtitle', $kompre->mahasiswa->prodi->Nama ?? '-')

@section('page-actions')
<div class="relative" x-data="{ cetakOpen: false }">
    <button type="button" @click="cetakOpen = !cetakOpen" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
        <span class="material-symbols-outlined text-lg">print</span>
        Cetak Dokumen
    </button>
    <div x-show="cetakOpen" x-cloak @click.outside="cetakOpen = false" class="absolute right-0 mt-2 w-72 bg-white rounded-lg elevation-2 border border-outline-variant py-2 z-10">
        <a href="{{ route('kompre-dokumen.sk-penguji', $kompre) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">SK Penunjukan Tim Penguji</a>
        <a href="{{ route('kompre-dokumen.undangan', $kompre) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Undangan Penguji</a>
    </div>
</div>
@endsection

@section('content')
<div class="flex items-center justify-between mb-gutter">
    <a href="{{ route('kompre-admin.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:underline">
        <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali
    </a>
    @if ($kompre->Lulus !== 'Y')
        <form method="POST" action="{{ route('kompre-admin.destroy', $kompre) }}" onsubmit="return confirm('Hapus pendaftaran Komprehensif ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg border border-error text-error font-label-sm text-label-sm hover:bg-error-container transition-colors">Hapus Pendaftaran</button>
        </form>
    @endif
</div>

@if ($kompre->Lulus === 'Y')
    <div class="mb-gutter rounded-lg border border-green-200 bg-green-50 text-green-800 p-4 font-body-sm text-body-sm">
        Komprehensif ini sudah dinyatakan Lulus dengan nilai rata-rata {{ number_format($kompre->NilaiRata, 2) }}. Data tidak dapat diubah lagi.
    </div>
@endif

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Registrasi &amp; Jadwal Utama</h3>
    <form method="POST" action="{{ route('kompre-admin.registrasi', $kompre) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="NoSK" label="No. SK Penguji" :value="$kompre->NoSK" :disabled="$kompre->Lulus === 'Y'" />
            <x-form.input name="TanggalDaftar" label="Tanggal Daftar" type="date" :value="optional($kompre->TanggalDaftar)->toDateString()" :disabled="$kompre->Lulus === 'Y'" />
            <x-form.input name="TanggalUjian" label="Tanggal Ujian" type="date" :value="optional($kompre->TanggalUjian)->toDateString()" required :disabled="$kompre->Lulus === 'Y'" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="JamMulai" label="Jam Mulai" type="time" :value="substr($kompre->JamMulai, 0, 5)" required :disabled="$kompre->Lulus === 'Y'" />
                <x-form.input name="JamSelesai" label="Jam Selesai" type="time" :value="substr($kompre->JamSelesai, 0, 5)" required :disabled="$kompre->Lulus === 'Y'" />
            </div>
            <x-form.select name="RuangID" label="Ruang" :options="$ruang->pluck('Nama', 'RuangID')" :selected="$kompre->RuangID" :disabled="$kompre->Lulus === 'Y'" />
            <x-form.select name="DosenID" label="Dosen Koordinator" :options="$dosen->pluck('Nama', 'Login')" :selected="$kompre->DosenID" :disabled="$kompre->Lulus === 'Y'" />
        </div>
        <x-form.textarea name="Keterangan" label="Keterangan" :value="$kompre->Keterangan" :disabled="$kompre->Lulus === 'Y'" />
        @if ($kompre->Lulus !== 'Y')
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Komponen Ujian</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Komponen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Penguji</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Ruang</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Nilai</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($kompre->komponen as $item)
                    @php($formId = 'komponen-form-'.$item->KompreDosenID)
                    <tr>
                        <td class="py-3 px-6 font-label-md text-label-md align-top">{{ $item->mataUji->Nama ?? '-' }}</td>
                        <td class="py-2 px-4 align-top">
                            <select form="{{ $formId }}" name="DosenID" class="w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white" @disabled($kompre->Lulus === 'Y')>
                                <option value="">Pilih...</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->Login }}" @selected($item->DosenID === $d->Login)>{{ $d->Nama }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 px-4 align-top">
                            <input form="{{ $formId }}" type="date" name="Tanggal" value="{{ optional($item->Tanggal)->toDateString() }}" class="w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm" @disabled($kompre->Lulus === 'Y')>
                        </td>
                        <td class="py-2 px-4 align-top">
                            <select form="{{ $formId }}" name="RuangID" class="w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white" @disabled($kompre->Lulus === 'Y')>
                                <option value="">Pilih...</option>
                                @foreach ($ruang as $r)
                                    <option value="{{ $r->RuangID }}" @selected($item->RuangID === $r->RuangID)>{{ $r->Nama }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 px-4 align-top text-center">
                            <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="Nilai" value="{{ $item->Nilai }}" class="w-24 px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm text-center" @disabled($kompre->Lulus === 'Y')>
                        </td>
                        <td class="py-2 px-4 align-top text-right">
                            <form id="{{ $formId }}" method="POST" action="{{ route('kompre-admin.komponen.update', $item) }}">
                                @csrf
                                @method('PUT')
                            </form>
                            @if ($kompre->Lulus !== 'Y')
                                <button type="submit" form="{{ $formId }}" class="px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Simpan</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada komponen ujian. Pastikan Setup Komponen Ujian sudah diisi untuk prodi ini sebelum mendaftarkan mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($kompre->Lulus !== 'Y')
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Finalisasi Kelulusan</h3>
        <form method="POST" action="{{ route('kompre-admin.lulus', $kompre) }}" onsubmit="return confirm('Nilai rata-rata akan dihitung otomatis dari seluruh komponen. Setelah disimpan, data tidak dapat diubah lagi. Lanjutkan?');" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="StatusLulusID" label="Status Kelulusan" :options="$statusLulus->pluck('Nama', 'StatusLulusID')" :selected="old('StatusLulusID')" required />
                <x-form.select name="Lulus" label="Hasil" :options="['Y' => 'Lulus', 'N' => 'Tidak Lulus']" :selected="old('Lulus')" required />
            </div>
            <x-form.textarea name="Keterangan" label="Catatan" :value="old('Keterangan', $kompre->Keterangan)" />
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Nilai Akhir</button>
            </div>
        </form>
    </div>
@endif
@endsection
