@extends('layouts.admin')

@section('title', 'Aplikan PMB - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => true],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Pendaftar PMB (Aplikan)')
@section('page-subtitle', number_format($aplikan->total()) . ' aplikan')

@section('content')
<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('aplikan.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Aplikan</a>
    <a href="{{ route('pmb.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Kandidat PMB</a>
    <a href="{{ route('pmbperiod.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Periode</a>
</div>

<form method="GET" action="{{ route('aplikan.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama, ID aplikan, atau NISN..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none">
    </div>
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Periode</label>
        <select name="PMBPeriodID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Periode</option>
            @foreach ($pmbPeriod as $p)
                <option value="{{ $p->PMBPeriodID }}" @selected(request('PMBPeriodID') === $p->PMBPeriodID)>{{ $p->Nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status</label>
        <select name="StatusAplikanID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Status</option>
            @foreach ($statusAplikan as $s)
                <option value="{{ $s->StatusAplikanID }}" @selected(request('StatusAplikanID') === $s->StatusAplikanID)>{{ $s->Nama }}</option>
            @endforeach
        </select>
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
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    @if (request()->hasAny(['q', 'PMBPeriodID', 'StatusAplikanID', 'ProdiID']))
        <a href="{{ route('aplikan.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">ID &amp; Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Periode</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($aplikan as $a)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <a href="{{ route('aplikan.show', $a) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $a->Nama ?? $a->AplikanID }}</a>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $a->AplikanID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->prodi->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->pmbPeriod->Nama ?? '-' }}</td>
                        <td class="py-3 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">{{ $a->statusAplikan->Nama ?? $a->StatusAplikanID }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data aplikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($aplikan->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $aplikan->links() }}</div>
    @endif
</div>
@endsection
