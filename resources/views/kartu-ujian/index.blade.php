@extends('layouts.admin')

@section('title', 'Kartu Ujian - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kartu Ujian UTS / UAS')
@section('page-subtitle', 'Jadwal ujian untuk matakuliah yang Anda ambil')

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal UTS</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal UAS</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($krs as $k)
                    @php
                        $uts = $utsByid->get($k->JadwalUTSID);
                        $uas = $uasById->get($k->JadwalUASID);
                    @endphp
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $k->mataKuliah->Nama ?? $k->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                            @if ($uts)
                                {{ $uts->Tanggal->translatedFormat('d M Y') }}, {{ $uts->JamMulai->format('H:i') }}<br>Ruang {{ $uts->RuangID ?: '-' }}
                            @else
                                <span class="text-on-surface-variant">Belum dijadwalkan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                            @if ($uas)
                                {{ $uas->Tanggal->translatedFormat('d M Y') }}, {{ $uas->JamMulai->format('H:i') }}<br>Ruang {{ $uas->RuangID ?: '-' }}
                            @else
                                <span class="text-on-surface-variant">Belum dijadwalkan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right space-x-2">
                            @if ($uts)
                                <a href="{{ route('kartu-ujian.show', ['jenis' => 'uts', 'krs' => $k]) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">Cetak UTS</a>
                            @endif
                            @if ($uas)
                                <a href="{{ route('kartu-ujian.show', ['jenis' => 'uas', 'krs' => $k]) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">Cetak UAS</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada matakuliah diambil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
