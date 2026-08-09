@extends('layouts.admin')

@section('title', 'Bimbingan: ' . ($ta->mahasiswa->Nama ?? $ta->MhswID) . ' - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => true],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = $dosen->prodi->Nama ?? 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
    $tipeSaya = $peranSaya === 'Pembimbing 1' ? 1 : 2;
    $sudahDinilai = (float) $ta->BobotNilai != 0;
@endphp

@section('page-title', $ta->mahasiswa->Nama ?? $ta->MhswID)
@section('page-subtitle', $ta->Judul . ' · Peran Anda: ' . $peranSaya)

@section('page-actions')
<a href="{{ route('dosen.ta.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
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
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->Tipe == 1 ? 'Pembimbing 1' : 'Pembimbing 2' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm">{{ $b->Catatan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat bimbingan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (! $bisaBimbingan)
        <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 font-body-sm text-body-sm text-on-surface-variant text-center">
            Anda ditugaskan sebagai {{ $peranSaya }} untuk TA ini — hanya Pembimbing yang dapat menambah log bimbingan.
        </div>
    @elseif (! $sudahDinilai)
        <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Tambah Log Bimbingan</h3>
            <form method="POST" action="{{ route('dosen.ta.bimbingan.store', $ta) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="Tipe" value="{{ $tipeSaya }}">
                <x-form.input name="TglBimbingan" label="Tanggal Bimbingan" type="date" :value="old('TglBimbingan', now()->format('Y-m-d'))" required />
                <x-form.textarea name="Catatan" label="Catatan / Topik Bimbingan" :value="old('Catatan')" required />
                <div class="flex justify-end gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Log Bimbingan</button>
                </div>
            </form>
        </div>
    @else
        <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 font-body-sm text-body-sm text-on-surface-variant text-center">
            TA ini sudah dinilai. Log bimbingan tidak dapat ditambah lagi.
        </div>
    @endif
@endsection
