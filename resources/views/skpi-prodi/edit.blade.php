@extends('layouts.admin')

@section('title', 'Teks SKPI: ' . $prodi->Nama . ' - SIAKAD Admin')

@section('page-title', 'Teks SKPI: ' . $prodi->Nama)
@section('page-subtitle', 'Naskah kompetensi/kualifikasi lulusan untuk SKPI')

@section('page-actions')
<a href="{{ route('skpi-prodi.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('skpi-prodi.update', $prodi) }}" class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant space-y-6 max-w-3xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.input name="Nama" label="Nama Program Studi (SKPI)" :value="old('Nama', $skpiProdi->Nama)" />
        <x-form.input name="Nama_en" label="Study Program Name (EN)" :value="old('Nama_en', $skpiProdi->Nama_en)" />
        <x-form.input name="GelarLengkap" label="Gelar Lengkap" :value="old('GelarLengkap', $skpiProdi->GelarLengkap)" />
        <x-form.input name="Gelar" label="Gelar (Singkatan)" :value="old('Gelar', $skpiProdi->Gelar)" />
        <x-form.input name="BahasaPengantar" label="Bahasa Pengantar" :value="old('BahasaPengantar', $skpiProdi->BahasaPengantar)" />
        <x-form.input name="BahasaPengantar_en" label="Language of Instruction" :value="old('BahasaPengantar_en', $skpiProdi->BahasaPengantar_en)" />
        <x-form.input name="LamaStudi" label="Lama Studi" :value="old('LamaStudi', $skpiProdi->LamaStudi)" placeholder="mis. 4 tahun" />
    </div>

    <x-form.textarea name="KemampuanKerja" label="Kemampuan Kerja (ID)" :value="old('KemampuanKerja', $skpiProdi->KemampuanKerja)" rows="3" />
    <x-form.textarea name="KemampuanKerja_en" label="Work Capability (EN)" :value="old('KemampuanKerja_en', $skpiProdi->KemampuanKerja_en)" rows="3" />
    <x-form.textarea name="PenguasaanPengetahuan" label="Penguasaan Pengetahuan (ID)" :value="old('PenguasaanPengetahuan', $skpiProdi->PenguasaanPengetahuan)" rows="3" />
    <x-form.textarea name="PenguasaanPengetahuan_en" label="Knowledge (EN)" :value="old('PenguasaanPengetahuan_en', $skpiProdi->PenguasaanPengetahuan_en)" rows="3" />
    <x-form.textarea name="SikapKhusus" label="Sikap Khusus (ID)" :value="old('SikapKhusus', $skpiProdi->SikapKhusus)" rows="3" />
    <x-form.textarea name="SikapKhusus_en" label="Special Attitude (EN)" :value="old('SikapKhusus_en', $skpiProdi->SikapKhusus_en)" rows="3" />

    <div class="flex justify-end pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
    </div>
</form>
@endsection
