@extends('layouts.admin')

@section('title', 'Pengelolaan Cuti Mahasiswa - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => true],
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

@section('page-title', 'Pengelolaan Cuti Mahasiswa')
@section('page-subtitle', number_format($ajuan->total()) . ' pengajuan cuti akademik')

@section('content')
<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('mahasiswa.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Data Mahasiswa</a>
    <a href="{{ route('status-cuti.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Cuti Akademik</a>
    <a href="{{ route('status-mhsw.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Status Mahasiswa</a>
</div>

<form method="GET" action="{{ route('status-cuti.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
        <input type="text" name="TahunID" value="{{ request('TahunID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <div class="w-40">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIM</label>
        <input type="text" name="MhswID" value="{{ request('MhswID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
        <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Prodi</option>
            @foreach ($prodi as $p)
                <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status Proses</label>
        <select name="Diproses" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua</option>
            <option value="N" @selected(request('Diproses') === 'N')>Belum Diproses</option>
            <option value="Y" @selected(request('Diproses') === 'Y')>Sudah Diproses</option>
        </select>
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    @if (request()->hasAny(['TahunID', 'MhswID', 'ProdiID', 'Diproses']))
        <a href="{{ route('status-cuti.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi / Program</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status Lama &rarr; Baru</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Proses</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($ajuan as $a)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $a->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $a->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->prodi->Nama ?? $a->ProdiID }}<div class="text-xs">{{ $a->program->Nama ?? '-' }}</div></td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->TahunID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->statusLama->Nama ?? $a->StatusMhswLama }} &rarr; {{ $a->statusBaru->Nama ?? $a->StatusMhswID }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($a->Diproses === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Sudah Diproses</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            @if ($a->Diproses !== 'Y')
                                <a href="{{ route('status-cuti.edit', $a) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                    <span class="material-symbols-outlined text-base">fact_check</span>
                                    Proses
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada pengajuan cuti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($ajuan->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $ajuan->links() }}</div>
    @endif
</div>
@endsection
