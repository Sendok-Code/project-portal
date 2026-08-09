@extends('layouts.admin')

@section('title', 'Praktek Kerja - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Praktek Kerja')
@section('page-subtitle', 'Pendaftaran dan status Praktek Kerja / KP / PKL')

@section('content')
@if (! $praktekKerja)
    @if ($bolehDaftar)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
            <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
                Anda terdaftar pada matakuliah Praktek Kerja. Silakan lengkapi data perusahaan tempat Anda melaksanakan Praktek Kerja untuk memulai proses.
            </div>
            <form method="POST" action="{{ route('praktek-kerja.store') }}" class="space-y-4">
                @csrf
                <x-form.input name="NamaPerusahaan" label="Nama Perusahaan/Instansi" :value="old('NamaPerusahaan')" required />
                <x-form.textarea name="AlamatPerusahaan" label="Alamat Perusahaan/Instansi" :value="old('AlamatPerusahaan')" required />
                <x-form.input name="KotaPerusahaan" label="Kota" :value="old('KotaPerusahaan')" />
                <x-form.input name="NamaPekerjaan" label="Deskripsi Pekerjaan/Bidang Kerja" :value="old('NamaPekerjaan')" required />
                <div class="flex justify-end gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Daftar Praktek Kerja</button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding text-center">
            <p class="font-body-md text-body-md text-on-surface-variant">Anda belum terdaftar KRS matakuliah Praktek Kerja, sehingga belum dapat mendaftar.</p>
        </div>
    @endif
@else
    @php
        $statusBadge = match ((int) $praktekKerja->Status) {
            1 => ['Disetujui', 'bg-green-50 text-green-700 border-green-100'],
            2 => ['Ditolak', 'bg-red-50 text-red-700 border-red-100'],
            default => ['Menunggu Persetujuan', 'bg-yellow-50 text-yellow-700 border-yellow-100'],
        };
    @endphp

    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $praktekKerja->NamaPerusahaan }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
        </div>
        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Alamat</dt><dd class="font-body-md text-body-md">{{ $praktekKerja->AlamatPerusahaan }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Kota</dt><dd class="font-body-md text-body-md">{{ $praktekKerja->KotaPerusahaan ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Bidang Kerja</dt><dd class="font-body-md text-body-md">{{ $praktekKerja->NamaPekerjaan }}</dd></div>

            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Daftar</dt><dd class="font-body-md text-body-md">{{ optional($praktekKerja->TglDaftar)->translatedFormat('d M Y') }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Periode Pelaksanaan</dt>
                <dd class="font-body-md text-body-md">
                    @if ($praktekKerja->Status === 1)
                        {{ optional($praktekKerja->TglMulai)->translatedFormat('d M Y') }} &ndash; {{ optional($praktekKerja->TglSelesai)->translatedFormat('d M Y') }}
                    @else
                        Belum ditentukan
                    @endif
                </dd>
            </div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Hasil Akhir</dt>
                <dd class="font-body-md text-body-md">
                    @if ($praktekKerja->Lulus === 'Y')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus ({{ $praktekKerja->GradeNilai }})</span>
                    @elseif (filled($praktekKerja->StatusLulusID))
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">{{ $praktekKerja->statusLulus->Nama ?? 'Belum Lulus' }}</span>
                    @else
                        Belum dinilai
                    @endif
                </dd>
            </div>

            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembimbing 1</dt><dd class="font-body-md text-body-md">{{ $praktekKerja->dosenPembimbing1->Nama ?? 'Belum ditentukan' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembimbing 2</dt><dd class="font-body-md text-body-md">{{ $praktekKerja->dosenPembimbing2->Nama ?? 'Belum ditentukan' }}</dd></div>
        </dl>
    </div>
@endif
@endsection
