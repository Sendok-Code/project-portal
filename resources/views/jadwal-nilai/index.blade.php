@extends('layouts.admin')

@section('title', 'Governance Nilai - SIAKAD Admin')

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

@section('page-title', 'Finalisasi & Revisi Nilai')
@section('page-subtitle', number_format($jadwal->total()) . ' kelas · Tahun Akademik ' . $tahunId)

@section('content')
<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Mata Kuliah</a>
    <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Jadwal</a>
    <a href="{{ route('jadwal-nilai.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Governance Nilai</a>
    <a href="{{ route('ujian.index', 'uts') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UTS</a>
    <a href="{{ route('ujian.index', 'uas') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Penjadwalan UAS</a>
    <a href="{{ route('ta-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">TA/Skripsi</a>
    <a href="{{ route('kompre-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Komprehensif</a>
    <a href="{{ route('praktek-kerja-admin.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Praktek Kerja</a>
    <a href="{{ route('remedial.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Remedial</a>
</div>

<form method="GET" action="{{ route('jadwal-nilai.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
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
    <label class="flex items-center gap-2 px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
        <input type="checkbox" name="belumFinal" value="1" @checked(request()->boolean('belumFinal'))>
        Hanya yang belum final (belum entri nilai)
    </label>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    @if (request()->hasAny(['ProdiID', 'belumFinal']))
        <a href="{{ route('jadwal-nilai.index', ['TahunID' => $tahunId]) }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Mahasiswa</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jadwal as $j)
                    <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ reopenOpen: false }">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $j->mataKuliah->Nama ?? $j->Nama }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->MKKode }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->prodi->Nama ?? $j->ProdiID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->dosen->Nama ?? 'Belum ditentukan' }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->krs_count }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($j->Final === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Final</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Final</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            @if ($j->Final === 'Y')
                                <button type="button" @click="reopenOpen = true" class="inline-flex items-center gap-1 px-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container-low transition-colors">
                                    <span class="material-symbols-outlined text-base">lock_open</span>
                                    Buka Revisi
                                </button>
                            @else
                                <form method="POST" action="{{ route('jadwal-nilai.finalize', $j) }}" onsubmit="return confirm('Finalisasi mata kuliah ini? Nilai tidak akan bisa diubah dosen setelah ini.');" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                        <span class="material-symbols-outlined text-base">lock</span>
                                        Finalisasi
                                    </button>
                                </form>
                            @endif

                            <x-modal show="reopenOpen" title="Buka Revisi Nilai: {{ $j->mataKuliah->Nama ?? $j->Nama }}" max-width="max-w-lg">
                                <form method="POST" action="{{ route('jadwal-nilai.reopen', $j) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-form.textarea name="Alasan" label="Alasan Revisi (min. 10 karakter)" required />
                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="reopenOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Buka Revisi</button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada jadwal untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jadwal->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwal->links() }}</div>
    @endif
</div>
@endsection
