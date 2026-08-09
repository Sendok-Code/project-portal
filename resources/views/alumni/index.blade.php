@extends('layouts.admin')

@section('title', 'Alumni - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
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

@section('page-title', 'Alumni')
@section('page-subtitle', number_format($alumni->total()) . ' alumni terdaftar')

@section('page-actions')
<a href="{{ route('wisuda.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Periode Wisuda</a>
@endsection

@section('content')
<form method="GET" action="{{ route('alumni.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari (NIM / Nama)</label>
        <input type="text" name="q" value="{{ request('q') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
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
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status Kerja</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($alumni as $a)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $a->mahasiswa->Nama ?? '-' }} {{ $a->Gelar }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $a->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $a->mahasiswa->prodi->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($a->SudahBekerja === 'Y')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Sudah Bekerja</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container-low text-on-surface-variant border border-outline-variant">Belum Bekerja</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('alumni.edit', $a) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">edit_note</span>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data alumni. Data alumni akan otomatis dibuat saat periode wisuda diproses.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($alumni->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $alumni->links() }}</div>
    @endif
</div>
@endsection
