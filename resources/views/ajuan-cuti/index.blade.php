@extends('layouts.admin')

@section('title', 'Cuti Akademik - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Pengajuan Cuti Akademik')
@section('page-subtitle', 'Pengajuan permohonan berhenti studi sementara secara online')

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Pengajuan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun Akademik</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status Lama &rarr; Baru</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status Proses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($ajuan as $a)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $a->TahunID }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->statusLama->Nama ?? $a->StatusMhswLama }} &rarr; {{ $a->statusBaru->Nama ?? $a->StatusMhswID }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($a->Diproses === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Sudah Diproses</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Diproses BAA</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan cuti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($bolehAjukan)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
            <div class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 text-yellow-800 p-4 font-body-sm text-body-sm">
                <p class="font-label-md text-label-md mb-2">Perhatian!</p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Halaman ini digunakan untuk pengajuan permohonan berhenti studi sementara.</li>
                    <li>Dengan menekan tombol "Ajukan Berhenti Studi Sementara", pengajuan Anda akan diproses lebih lanjut oleh Bagian Akademik.</li>
                    <li>Data Rencana Studi (KRS) semester berjalan akan dibatalkan otomatis saat pengajuan disetujui.</li>
                </ul>
            </div>
            <form method="POST" action="{{ route('ajuan-cuti.store') }}" onsubmit="return confirm('Anda yakin ingin mengajukan cuti akademik?');" class="flex items-end gap-4">
                @csrf
                <div class="w-40">
                    <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
                    <input type="text" name="TahunID" value="{{ $tahunId }}" readonly class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-surface-container-lowest">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Ajukan Berhenti Studi Sementara</button>
            </form>
        </div>
    @elseif ($tahun && $tahun->TglCuti)
        <p class="font-body-sm text-body-sm text-on-surface-variant">Pengajuan cuti online untuk periode berjalan berakhir tanggal {{ $tahun->TglCuti->translatedFormat('d M Y') }}, atau Anda sudah memiliki pengajuan yang belum diproses.</p>
    @else
        <p class="font-body-sm text-body-sm text-on-surface-variant">Periode pengajuan cuti online belum diatur oleh Bagian Akademik.</p>
    @endif
@endsection
