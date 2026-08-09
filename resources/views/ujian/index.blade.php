@extends('layouts.admin')

@section('title', 'Penjadwalan ' . strtoupper($jenis) . ' - SIAKAD Admin')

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

@section('page-title', 'Penjadwalan ' . strtoupper($jenis))
@section('page-subtitle', number_format($jadwal->total()) . ' kelas · Tahun Akademik ' . $tahunId)

@section('content')
<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Mata Kuliah</a>
    <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Jadwal</a>
    <a href="{{ route('jadwal-nilai.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Governance Nilai</a>
    <a href="{{ route('ujian.index', 'uts') }}" class="px-4 py-1.5 {{ $jenis === 'uts' ? 'bg-white shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }} rounded-md font-label-sm text-label-sm">Penjadwalan UTS</a>
    <a href="{{ route('ujian.index', 'uas') }}" class="px-4 py-1.5 {{ $jenis === 'uas' ? 'bg-white shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }} rounded-md font-label-sm text-label-sm">Penjadwalan UAS</a>
    <a href="{{ route('ta-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">TA/Skripsi</a>
    <a href="{{ route('kompre-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Komprehensif</a>
    <a href="{{ route('praktek-kerja-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Praktek Kerja</a>
    <a href="{{ route('remedial.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Remedial</a>
</div>

<form method="GET" action="{{ route('ujian.index', $jenis) }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
        <input type="text" name="TahunID" value="{{ $tahunId }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <div class="w-56">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
        <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Prodi</option>
            @foreach ($prodi as $p)
                <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal Ujian</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jadwal as $j)
                    @php $ujian = $ujianByJadwal->get($j->JadwalID); @endphp
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ jadwalkanOpen: false }">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $j->mataKuliah->Nama ?? $j->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->prodi->Nama ?? $j->ProdiID }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->krs_count }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                            @if ($ujian)
                                {{ $ujian->Tanggal->translatedFormat('d M Y') }}, {{ $ujian->JamMulai->format('H:i') }}&ndash;{{ $ujian->JamSelesai->format('H:i') }}
                                <br>Ruang: {{ $ujian->RuangID ?: '-' }}
                            @else
                                <span class="text-on-surface-variant">Belum dijadwalkan</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="jadwalkanOpen = true" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">event</span>
                                    {{ $ujian ? 'Ubah' : 'Jadwalkan' }}
                                </button>
                                @if ($ujian)
                                    <form method="POST" action="{{ route('ujian.destroy', [$jenis, $j]) }}" onsubmit="return confirm('Hapus jadwal {{ strtoupper($jenis) }} ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <x-modal show="jadwalkanOpen" title="Jadwalkan {{ strtoupper($jenis) }}: {{ $j->mataKuliah->Nama ?? $j->Nama }}" max-width="max-w-lg">
                                <form method="POST" action="{{ route('ujian.store', [$jenis, $j]) }}" class="space-y-4 text-left">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <x-form.input name="Tanggal" label="Tanggal Ujian" type="date" :value="optional($ujian?->Tanggal)->format('Y-m-d')" required />
                                        <x-form.input name="RuangID" label="Ruang" :value="$ujian?->RuangID" />
                                        <x-form.input name="JamMulai" label="Jam Mulai" type="time" :value="optional($ujian?->JamMulai)->format('H:i')" required />
                                        <x-form.input name="JamSelesai" label="Jam Selesai" type="time" :value="optional($ujian?->JamSelesai)->format('H:i')" required />
                                    </div>
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="jadwalkanOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Jadwal</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada jadwal untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jadwal->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwal->links() }}</div>
    @endif
</div>
@endsection
