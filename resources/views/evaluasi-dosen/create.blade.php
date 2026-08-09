@extends('layouts.admin')

@section('title', 'Evaluasi Dosen: ' . ($krs->mataKuliah->Nama ?? $krs->Nama) . ' - SIAKAD Mahasiswa')

@php
    $mhsw = \Illuminate\Support\Facades\Auth::guard('mhsw')->user();
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');

    $skala = [
        1 => 'Sangat Tidak Sesuai/Sangat Tidak Puas/Sangat Kurang',
        2 => 'Tidak Sesuai/Tidak Puas/Kurang',
        3 => 'Kurang Sesuai/Kurang Puas/Jarang/Cukup',
        4 => 'Sesuai/Puas/Sering/Baik',
        5 => 'Sangat Sesuai/Sangat Puas/Selalu/Sangat Baik',
    ];
@endphp

@section('page-title', 'Evaluasi Dosen')
@section('page-subtitle', ($krs->mataKuliah->Nama ?? $krs->Nama) . ' — ' . ($krs->dosen->Nama ?? 'Belum ditentukan'))

@section('page-actions')
<a href="{{ route('evaluasi-dosen.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('evaluasi-dosen.store', $krs) }}" class="space-y-6">
    @csrf

    @foreach ($butir as $namaKategori => $daftarButir)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $namaKategori }}</h3>
            </div>
            <div class="p-card-padding space-y-6">
                @foreach ($daftarButir as $i => $b)
                    <div>
                        <p class="font-label-md text-label-md mb-2">{{ $i + 1 }}. {{ $b->Pertanyaan }}</p>
                        <div class="space-y-1.5 pl-4">
                            @foreach ($skala as $nilai => $label)
                                <label class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant cursor-pointer">
                                    <input type="radio" name="jawaban[{{ $b->ButirID }}]" value="{{ $nilai }}" required class="text-secondary focus:ring-secondary">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Penilaian</button>
    </div>
</form>
@endsection
