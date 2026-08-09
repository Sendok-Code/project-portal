@extends('layouts.admin')

@section('title', 'Wisuda - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Pendaftaran Wisuda')
@section('page-subtitle', 'Daftar untuk mengikuti periode kelulusan')

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Pendaftaran Saya</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Periode Wisuda</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($wisudawan as $w)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <a href="{{ route('wisudawan.show', $w) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $w->wisuda->Nama ?? '-' }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ optional($w->wisuda->TglWisuda ?? null)->translatedFormat('d M Y') ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $w->Judul }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($w->Valid === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Tervalidasi</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Validasi</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                @if ($w->Valid !== 'Y')
                                    <form method="POST" action="{{ route('wisudawan.destroy', $w) }}" onsubmit="return confirm('Batalkan pendaftaran wisuda ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Batalkan">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Anda belum terdaftar wisuda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($wisudaTersedia->isNotEmpty())
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
            <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Daftar Wisuda Baru</h3>
            </div>
            <form method="POST" action="{{ route('wisudawan.store') }}" class="p-card-padding space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.select name="WisudaID" label="Periode Wisuda" :options="$wisudaTersedia->pluck('Nama', 'WisudaID')" :selected="old('WisudaID')" required />
                    <x-form.input name="Judul" label="Judul Skripsi/Tugas Akhir" :value="old('Judul')" required />
                    <x-form.input name="TglSidang" label="Tanggal Sidang" type="date" :value="old('TglSidang')" />
                    <x-form.input name="Pembimbing" label="Pembimbing 1" :value="old('Pembimbing')" />
                    <x-form.input name="Pembimbing2" label="Pembimbing 2" :value="old('Pembimbing2')" />
                    <x-form.input name="Toefl" label="Skor TOEFL" type="number" :value="old('Toefl')" />
                    <x-form.select name="UkuranToga" label="Ukuran Toga" :options="['S'=>'S','M'=>'M','L'=>'L','XL'=>'XL','XXL'=>'XXL']" :selected="old('UkuranToga')" />
                    <x-form.select name="UkuranTopi" label="Ukuran Topi" :options="['S'=>'S','M'=>'M','L'=>'L','XL'=>'XL']" :selected="old('UkuranTopi')" />
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Daftar Wisuda</button>
                </div>
            </form>
        </div>
    @endif
@endsection
