@extends('layouts.admin')

@section('title', 'Verifikasi Wisuda: ' . ($wisudawan->mahasiswa->Nama ?? $wisudawan->MhswID) . ' - SIAKAD Admin')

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

@section('page-title', $wisudawan->mahasiswa->Nama ?? $wisudawan->MhswID)
@section('page-subtitle', $wisudawan->wisuda->Nama ?? '-')

@section('page-actions')
<a href="{{ route('wisuda.show', $wisudawan->WisudaID) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
@if ($wisudawan->Valid === 'Y')
    <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 mb-gutter font-body-sm text-body-sm">
        <p>Pendaftaran ini sudah <b>tervalidasi</b>. No. Ijazah: <b>{{ $wisudawan->NomerIjazah }}</b> · No. Transkrip: <b>{{ $wisudawan->NomerTranskrip }}</b></p>
        <form method="POST" action="{{ route('wisudawan-admin.pin', $wisudawan) }}" class="flex items-end gap-2 mt-3">
            @csrf @method('PUT')
            <div class="w-64">
                <label class="block font-label-sm text-label-sm mb-1">No. Ijazah Nasional (PIN, dari Dikti)</label>
                <input type="text" name="PIN" value="{{ $wisudawan->PIN }}" class="w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            </div>
            <button type="submit" class="px-4 py-1.5 bg-secondary text-white rounded-lg font-label-sm text-label-sm">Simpan PIN</button>
        </form>

        <div class="relative inline-block mt-3" x-data="{ cetakOpen: false }">
            <button type="button" @click="cetakOpen = !cetakOpen" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-green-300 bg-white text-green-800 font-label-sm text-label-sm hover:bg-green-100 transition-colors">
                <span class="material-symbols-outlined text-base">print</span>
                Cetak Dokumen
            </button>
            <div x-show="cetakOpen" x-cloak @click.outside="cetakOpen = false" class="absolute left-0 mt-2 w-64 bg-white rounded-lg elevation-2 border border-outline-variant py-2 z-10 text-on-surface">
                <a href="{{ route('wisuda-dokumen.ijazah', $wisudawan) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Ijazah</a>
                <a href="{{ route('wisuda-dokumen.transkrip', $wisudawan) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Transkrip Akademik</a>
                <a href="{{ route('wisuda-dokumen.skpi', $wisudawan) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">SKPI</a>
                <a href="{{ route('wisuda-dokumen.berita-acara', $wisudawan) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Berita Acara Sidang</a>
            </div>
        </div>
    </div>
@endif

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Data Wisudawan</h3>
    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Judul</dt><dd class="font-body-md text-body-md">{{ $wisudawan->Judul ?: '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">IPK</dt><dd class="font-body-md text-body-md">{{ number_format((float) $wisudawan->IPK, 2) }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Predikat</dt><dd class="font-body-md text-body-md">{{ $wisudawan->Predikat ?: '-' }}</dd></div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Bebas SPP (Keuangan)</dt>
            <dd class="font-body-md text-body-md">
                @if (($wisudawan->mahasiswa->BebasSPP ?? 'N') === 'Y')
                    <span class="text-green-700">Bebas SPP</span>
                @else
                    <span class="text-amber-700">Belum Bebas SPP</span>
                @endif
                <span class="block font-body-sm text-body-sm text-on-surface-variant">(informasi, bukan penghalang validasi)</span>
            </dd>
        </div>
        <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Poin Keskul</dt>
            <dd class="font-body-md text-body-md">
                @if ($keskulWaived)
                    <span class="text-on-surface-variant">{{ $keskulPoin }} poin (dibebaskan dari syarat 60 poin)</span>
                @elseif ($keskulPoin >= 60)
                    <span class="text-green-700">{{ $keskulPoin }} poin — Memenuhi syarat</span>
                @else
                    <span class="text-amber-700">{{ $keskulPoin }} poin — Belum mencapai 60 poin</span>
                @endif
                <a href="{{ route('keskul-admin.show', $wisudawan->MhswID) }}" class="block font-body-sm text-body-sm text-secondary hover:underline">Lihat rincian keskul</a>
            </dd>
        </div>
    </dl>
</div>

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Checklist Prasyarat Kelulusan</h3>
    @if ($prasyarat->isEmpty())
        <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada item prasyarat terdaftar. <a href="{{ route('wisuda-prasyarat.index') }}" class="text-secondary hover:underline">Tambahkan di Prasyarat Wisuda</a> terlebih dahulu.</p>
    @else
        <form method="POST" action="{{ route('wisudawan-admin.prasyarat', $wisudawan) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($prasyarat as $p)
                    <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
                        <input type="checkbox" name="Prasyarat[]" value="{{ $p->PrasyaratID }}" @checked(in_array($p->PrasyaratID, $dipilih, true)) @disabled($wisudawan->Valid === 'Y')>
                        {{ $p->Nama }}
                    </label>
                @endforeach
            </div>
            @unless ($wisudawan->Valid === 'Y')
                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Checklist</button>
                </div>
            @endunless
        </form>
    @endif

    <div class="mt-4 pt-4 border-t border-outline-variant flex items-center justify-between">
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            Status prasyarat:
            @if ($wisudawan->PrasyaratLengkap === 'Y')
                <span class="text-green-700 font-medium">Lengkap</span>
            @else
                <span class="text-amber-700 font-medium">Belum Lengkap</span>
            @endif
        </p>
        @if ($wisudawan->Valid !== 'Y')
            <form method="POST" action="{{ route('wisudawan-admin.validasi', $wisudawan) }}" onsubmit="return confirm('Validasi pendaftaran wisuda ini? Nomor ijazah/transkrip akan diterbitkan dan data tidak dapat diubah lagi.');">
                @csrf
                @method('PUT')
                <button type="submit" @disabled($wisudawan->PrasyaratLengkap !== 'Y') class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all disabled:opacity-40 disabled:cursor-not-allowed">Validasi &amp; Terbitkan Ijazah</button>
            </form>
        @endif
    </div>
</div>
@endsection
