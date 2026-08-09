@extends('layouts.admin')

@section('title', 'Presensi - ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => true],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
@endphp

@section('page-title', 'Presensi: ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama))
@section('page-subtitle', $jadwal->MKKode . ' · ' . $jadwal->TahunID . ' · ' . $sesi->count() . ' pertemuan tercatat')

@section('page-actions')
<a href="{{ route('dosen.kelas.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('dosen.presensi.store', $jadwal) }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap items-end gap-3">
        @csrf
        <div class="w-44">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal Pertemuan</label>
            <input type="date" name="Tanggal" required class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <div class="w-36">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tipe</label>
            <select name="Tipe" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                <option value="KULIAH">Kuliah</option>
                <option value="UTS">UTS</option>
                <option value="UAS">UAS</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md hover:elevation-1 transition-all">
            Tambah Pertemuan {{ $sesi->count() + 1 }}
        </button>
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Pertemuan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tipe</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($sesi as $s)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $s->Pertemuan }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tanggal?->translatedFormat('d M Y') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tipe }}</td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('dosen.presensi.show', [$jadwal, $s]) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">checklist</span>
                                    Isi Presensi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pertemuan tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
