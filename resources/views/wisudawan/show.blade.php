@extends('layouts.admin')

@section('title', 'Detail Wisuda - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', $wisudawan->wisuda->Nama ?? 'Detail Pendaftaran Wisuda')
@section('page-subtitle', $wisudawan->Judul)

@section('page-actions')
<a href="{{ route('wisudawan.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-2xl">
    <dl class="space-y-3">
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Periode Wisuda</dt><dd class="font-body-md text-body-md">{{ $wisudawan->wisuda->Nama ?? '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Wisuda</dt><dd class="font-body-md text-body-md">{{ optional($wisudawan->wisuda->TglWisuda ?? null)->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Judul Skripsi/Tugas Akhir</dt><dd class="font-body-md text-body-md">{{ $wisudawan->Judul }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembimbing</dt><dd class="font-body-md text-body-md">{{ $wisudawan->Pembimbing ?: '-' }}{{ $wisudawan->Pembimbing2 ? ', '.$wisudawan->Pembimbing2 : '' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">IPK</dt><dd class="font-body-md text-body-md">{{ number_format((float) $wisudawan->IPK, 2) }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Ukuran Toga / Topi</dt><dd class="font-body-md text-body-md">{{ $wisudawan->UkuranToga ?: '-' }} / {{ $wisudawan->UkuranTopi ?: '-' }}</dd></div>
        <div>
            <dt class="font-label-sm text-label-sm text-on-surface-variant">Status</dt>
            <dd class="font-body-md text-body-md">
                @if ($wisudawan->Valid === 'Y')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Tervalidasi</span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Validasi</span>
                @endif
            </dd>
        </div>
    </dl>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant max-w-2xl mt-gutter overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest flex items-center justify-between">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Prasyarat Kelulusan</h3>
        @if ($wisudawan->PrasyaratLengkap === 'Y')
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lengkap</span>
        @else
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Lengkap</span>
        @endif
    </div>
    <ul class="divide-y divide-outline-variant">
        @forelse ($prasyarat as $p)
            @php($selesai = in_array($p->PrasyaratID, $dipilih, true))
            <li class="p-card-padding flex items-center gap-3">
                <span class="material-symbols-outlined {{ $selesai ? 'text-green-600' : 'text-on-surface-variant' }}">{{ $selesai ? 'check_circle' : 'radio_button_unchecked' }}</span>
                <span class="font-body-md text-body-md {{ $selesai ? 'text-on-surface' : 'text-on-surface-variant' }}">{{ $p->Nama }}</span>
            </li>
        @empty
            <li class="p-card-padding font-body-sm text-body-sm text-on-surface-variant">Tidak ada daftar prasyarat yang dikonfigurasi.</li>
        @endforelse
    </ul>
    <div class="p-card-padding bg-surface-container-lowest border-t border-outline-variant font-body-sm text-body-sm text-on-surface-variant">
        Checklist ini diverifikasi oleh staf BAA. Hubungi BAA jika ada item yang menurut Anda sudah selesai namun belum tercentang.
    </div>
</div>
@endsection
