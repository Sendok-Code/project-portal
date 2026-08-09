@extends('layouts.admin')

@section('title', 'Pindah Prodi: ' . $mhsw->Nama . ' - SIAKAD Admin')

@section('page-title', 'Pindah Program Studi')
@section('page-subtitle', $mhsw->Nama . ' (' . $mhsw->MhswID . ') · saat ini di ' . ($mhsw->prodi->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('mhsw-pindahan.prodi.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
        Memindahkan mahasiswa ke program studi lain akan menerbitkan <b>NIM baru</b> dan menutup (Keluar) data mahasiswa lama. Riwayat akademik lama tetap tersimpan di NIM lama; gunakan menu <b>Konversi Nilai Pindahan</b> untuk memindahkan nilai yang diakui ke NIM baru.
    </div>

    <form method="GET" action="{{ route('mhsw-pindahan.prodi.edit', $mhsw) }}" class="flex flex-wrap gap-3 items-end mb-4">
        <div class="w-72">
            <x-form.select name="ProdiID" label="Program Studi Tujuan" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$targetProdiId" required />
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Pilih</button>
    </form>

    @if ($targetProdiId !== '')
        <form method="POST" action="{{ route('mhsw-pindahan.prodi.store', $mhsw) }}" class="space-y-4 max-w-xl">
            @csrf
            <input type="hidden" name="ProdiID" value="{{ $targetProdiId }}">
            <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" required />
            @if ($tahun->isEmpty())
                <div class="rounded-lg border border-red-200 bg-red-50 text-red-700 p-4 font-body-sm text-body-sm">
                    Belum ada kalender akademik (Tahun Akademik) untuk program studi ini. Tambahkan dahulu di menu Akademik &rarr; Tahun Akademik.
                </div>
            @else
                <x-form.select name="TahunID" label="Tahun Akademik" :options="$tahun->pluck('Nama', 'TahunID')" :selected="old('TahunID')" required />
            @endif
            <label class="flex items-center gap-2">
                <input type="checkbox" name="MahasiswaBaru" value="1" class="rounded border-outline-variant">
                <span class="font-body-sm text-body-sm">Perlakukan sebagai Mahasiswa Baru (pindahkan juga data PMB/tagihan awal ke NIM baru)</span>
            </label>
            <x-form.textarea name="CatatanKeluar" label="Catatan (opsional)" :value="old('CatatanKeluar')" rows="2" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all" @if($tahun->isEmpty()) disabled @endif>Proses Pindah Prodi</button>
            </div>
        </form>
    @endif
</div>
@endsection
