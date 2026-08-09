@extends('layouts.admin')

@section('title', 'TA / Skripsi - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Tugas Akhir / Skripsi')
@section('page-subtitle', 'Pendaftaran dan status pengerjaan tugas akhir')

@section('content')
@if (! $ta)
    @if ($bolehDaftar)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
            <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
                Anda terdaftar pada matakuliah Tugas Akhir/Skripsi. Silakan ajukan judul untuk memulai proses.
            </div>
            <form method="POST" action="{{ route('ta.store') }}" class="space-y-4">
                @csrf
                <x-form.input name="Judul" label="Judul Tugas Akhir/Skripsi" :value="old('Judul')" required />
                <x-form.textarea name="Deskripsi" label="Deskripsi/Abstrak Singkat (opsional)" :value="old('Deskripsi')" />
                <div class="flex justify-end gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Daftar TA/Skripsi</button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding text-center">
            <p class="font-body-md text-body-md text-on-surface-variant">Anda belum terdaftar KRS matakuliah Tugas Akhir/Skripsi, sehingga belum dapat mendaftar TA/Skripsi.</p>
        </div>
    @endif
@else
    @php
        $statusBadge = match ((int) $ta->Status) {
            1 => ['Disetujui', 'bg-green-50 text-green-700 border-green-100'],
            2 => ['Ditolak', 'bg-red-50 text-red-700 border-red-100'],
            default => ['Menunggu Persetujuan', 'bg-yellow-50 text-yellow-700 border-yellow-100'],
        };
    @endphp

    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $ta->Judul }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
        </div>
        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembimbing 1</dt><dd class="font-body-md text-body-md">{{ $ta->dosenPembimbing->Nama ?? 'Belum ditentukan' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Pembimbing 2</dt><dd class="font-body-md text-body-md">{{ $ta->dosenPembimbing2->Nama ?? ($ta->coAdvisors->first()->dosen->Nama ?? '-') }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Daftar</dt><dd class="font-body-md text-body-md">{{ optional($ta->TglDaftar)->translatedFormat('d M Y') }}</dd></div>

            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Seminar Proposal</dt>
                <dd class="font-body-md text-body-md">
                    @if ($ta->PengujiProposal)
                        {{ optional($ta->TglUjianProposal)->translatedFormat('d M Y') }} · {{ $ta->dosenPengujiProposal->Nama ?? '-' }}
                    @else
                        Belum dijadwalkan
                    @endif
                </dd>
            </div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Seminar Hasil / Ujian</dt>
                <dd class="font-body-md text-body-md">
                    @if ($ta->Penguji)
                        {{ optional($ta->TglUjian)->translatedFormat('d M Y') }} · {{ $ta->dosenPenguji->Nama ?? '-' }}
                    @else
                        Belum dijadwalkan
                    @endif
                </dd>
            </div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Hasil Akhir</dt>
                <dd class="font-body-md text-body-md">
                    @if ($ta->Lulus === 'Y')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Lulus ({{ $ta->GradeNilai }})</span>
                    @elseif (filled($ta->StatusLulusID))
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">{{ $ta->statusLulus->Nama ?? 'Belum Lulus' }}</span>
                    @else
                        Belum dinilai
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Bimbingan ({{ $ta->bimbingan->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pembimbing</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($ta->bimbingan as $b)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->TglBimbingan->translatedFormat('d M Y') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->Tipe == 1 ? ($ta->dosenPembimbing->Nama ?? 'Pembimbing 1') : ($ta->dosenPembimbing2->Nama ?? 'Pembimbing 2') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm">{{ $b->Catatan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat bimbingan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
