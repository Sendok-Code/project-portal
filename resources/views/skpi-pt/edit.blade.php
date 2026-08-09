@extends('layouts.admin')

@section('title', 'Teks SKPI Institusi - SIAKAD Admin')

@section('page-title', 'Teks SKPI Institusi')
@section('page-subtitle', 'Naskah pembuka & sistem pendidikan yang tampil di SKPI (Surat Keterangan Pendamping Ijazah)')

@section('content')
<form method="POST" action="{{ route('skpi-pt.update') }}" class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant space-y-6 max-w-3xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.input name="Nama" label="Nama Institusi" :value="old('Nama', $skpiPt->Nama)" />
        <x-form.input name="Nama_en" label="Institution Name (EN)" :value="old('Nama_en', $skpiPt->Nama_en)" />
        <x-form.input name="SK_PT" label="No. SK Pendirian" :value="old('SK_PT', $skpiPt->SK_PT)" />
    </div>

    <x-form.textarea name="PembukaSKPI" label="Naskah Pembuka (Bahasa Indonesia)" :value="old('PembukaSKPI', $skpiPt->PembukaSKPI)" rows="4" />
    <x-form.textarea name="PembukaSKPI_en" label="Opening Text (English)" :value="old('PembukaSKPI_en', $skpiPt->PembukaSKPI_en)" rows="4" />
    <x-form.textarea name="SistemPendidikan" label="Sistem Pendidikan (Bahasa Indonesia)" :value="old('SistemPendidikan', $skpiPt->SistemPendidikan)" rows="4" />
    <x-form.textarea name="SistemPendidikan_en" label="Education System (English)" :value="old('SistemPendidikan_en', $skpiPt->SistemPendidikan_en)" rows="4" />

    <div class="flex justify-end pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
    </div>
</form>
@endsection
