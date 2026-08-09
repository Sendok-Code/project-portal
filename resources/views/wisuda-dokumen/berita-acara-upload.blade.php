@extends('layouts.admin')

@section('title', 'Berita Acara Sidang: ' . ($wisudawan->mahasiswa->Nama ?? $wisudawan->MhswID) . ' - SIAKAD Admin')

@section('page-title', 'Berita Acara Sidang')
@section('page-subtitle', $wisudawan->mahasiswa->Nama ?? $wisudawan->MhswID)

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-lg">
    <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
        Belum ada berkas berita acara sidang yang diunggah untuk mahasiswa ini. Unggah hasil pindai (scan) berita acara sidang skripsi/TA (format gambar).
    </p>
    <form method="POST" action="{{ route('wisuda-dokumen.berita-acara.upload', $wisudawan) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="file" name="foto" accept="image/*" required class="block w-full text-sm">
        @error('foto')
            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
        @enderror
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Unggah</button>
    </form>
</div>
@endsection
