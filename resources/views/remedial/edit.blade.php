@extends('layouts.admin')

@section('title', 'Kelola Remedial: ' . $remedial->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => true],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', $remedial->Nama)
@section('page-subtitle', $remedial->MKKode . ' · ' . $remedial->TahunID . ' · ' . ($remedial->prodi->Nama ?? $remedial->ProdiID))

@section('page-actions')
<div class="flex items-center gap-3">
    @if ($remedial->Final !== 'Y')
        <form method="POST" action="{{ route('remedial.destroy', $remedial) }}" onsubmit="return confirm('Hapus kelas remedial ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg border border-error text-error font-label-sm text-label-sm hover:bg-error-container transition-colors">Hapus</button>
        </form>
    @endif
    <a href="{{ route('remedial.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</div>
@endsection

@section('content')
@if ($remedial->Final === 'Y')
    <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 mb-gutter font-body-sm text-body-sm">
        Kelas remedial ini sudah <b>difinalisasi</b>. Nilai yang lebih baik dari nilai asli telah diperbarui ke transkrip mahasiswa.
    </div>
@endif

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail Kelas</h3>
    <form method="POST" action="{{ route('remedial.update', $remedial) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.select name="DosenID" label="Dosen Pengampu" :options="$dosen->pluck('Nama', 'Login')" :selected="$remedial->DosenID" :disabled="$remedial->Final === 'Y'" />
            <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="$remedial->Kapasitas" :disabled="$remedial->Final === 'Y'" />
            <x-form.input name="TglMulai" label="Tanggal Mulai" type="date" :value="$remedial->TglMulai?->format('Y-m-d')" :disabled="$remedial->Final === 'Y'" />
            <x-form.input name="TglSelesai" label="Tanggal Selesai" type="date" :value="$remedial->TglSelesai?->format('Y-m-d')" :disabled="$remedial->Final === 'Y'" />
            <x-form.input name="TglUjian" label="Tanggal Ujian" type="date" :value="$remedial->TglUjian?->format('Y-m-d')" :disabled="$remedial->Final === 'Y'" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="JamMulaiUjian" label="Jam Mulai" type="time" :value="$remedial->JamMulaiUjian" :disabled="$remedial->Final === 'Y'" />
                <x-form.input name="JamSelesaiUjian" label="Jam Selesai" type="time" :value="$remedial->JamSelesaiUjian" :disabled="$remedial->Final === 'Y'" />
            </div>
            <x-form.select name="UjianRuangID" label="Ruang Ujian" :options="$ruang->pluck('Nama', 'RuangID')" :selected="$remedial->UjianRuangID" :disabled="$remedial->Final === 'Y'" />
        </div>
        @unless ($remedial->Final === 'Y')
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        @endunless
    </form>
</div>

@if ($remedial->Final !== 'Y')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Mahasiswa Layak Remedial ({{ $eligibleKrs->count() }})</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Mahasiswa dengan KRS final pada mata kuliah ini dan nilai yang diset "Bisa Remedial" di skala nilai prodi.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nilai Asli</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($eligibleKrs as $krs)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $krs->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $krs->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->GradeNilai }}</td>
                        <td class="py-3 px-6 text-right">
                            <form method="POST" action="{{ route('remedial.peserta.store', $remedial) }}">
                                @csrf
                                <input type="hidden" name="KRSID" value="{{ $krs->KRSID }}">
                                <button type="submit" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Daftarkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada mahasiswa yang layak didaftarkan saat ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Peserta Remedial ({{ $remedial->peserta->count() }})</h3>
    </div>
    <form id="nilai-remedial-form" method="POST" action="{{ route('remedial.nilai.update', $remedial) }}">
        @csrf
        @method('PUT')
    </form>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nilai Asli</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nilai Remedial</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($remedial->peserta as $p)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $p->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $p->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->krsAsli->GradeNilai ?? '-' }}</td>
                        <td class="py-2 px-4">
                            <select form="nilai-remedial-form" name="NilaiID[{{ $p->KRSRemedialID }}]" class="w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white" @disabled($remedial->Final === 'Y')>
                                <option value="">Pilih...</option>
                                @foreach ($nilai as $n)
                                    <option value="{{ $n->NilaiID }}" @selected($p->GradeNilai === $n->Nama)>{{ $n->Nama }} (Bobot {{ $n->Bobot }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 px-4 text-right">
                            @if ($remedial->Final !== 'Y')
                                <form method="POST" action="{{ route('remedial.peserta.destroy', $p) }}" onsubmit="return confirm('Keluarkan mahasiswa ini dari kelas remedial?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error text-xs">Keluarkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada peserta.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($remedial->Final !== 'Y' && $remedial->peserta->count() > 0)
        <div class="p-card-padding border-t border-outline-variant flex justify-between items-center">
            <p class="font-body-sm text-body-sm text-on-surface-variant">Nilai yang lebih baik dari nilai asli akan diperbarui ke transkrip saat kelas difinalisasi.</p>
            <button type="submit" form="nilai-remedial-form" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Nilai</button>
        </div>
    @endif

    @if ($remedial->Final !== 'Y' && $remedial->peserta->count() > 0)
        <div class="p-card-padding border-t border-outline-variant bg-surface-container-lowest flex justify-end">
            <form method="POST" action="{{ route('remedial.finalisasi', $remedial) }}" onsubmit="return confirm('Finalisasi kelas remedial? Data tidak dapat diubah setelah ini.');">
                @csrf
                @method('PUT')
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Finalisasi Kelas Remedial</button>
            </form>
        </div>
    @endif
</div>
@endsection
