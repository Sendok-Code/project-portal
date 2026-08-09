@extends('layouts.admin')

@section('title', 'Administrasi Keskul - SIAKAD Admin')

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

@section('page-title', 'Administrasi Keskul')
@section('page-subtitle', number_format($mahasiswa->total()) . ' mahasiswa dengan pengajuan keskul')

@section('page-actions')
<a href="{{ route('keskul-katalog.unsur') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Kelola Katalog</a>
@endsection

@section('content')
<form method="GET" action="{{ route('keskul-admin.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-56">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
        <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Prodi</option>
            @foreach ($prodi as $p)
                <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status</label>
        <select name="status" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua</option>
            <option value="menunggu" @selected(request('status') === 'menunggu')>Ada yang Menunggu</option>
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
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Menunggu</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Disetujui</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Ditolak</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Total Poin</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($mahasiswa as $m)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $m->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $m->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $m->mahasiswa->prodi->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($m->menunggu > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">{{ $m->menunggu }}</span>
                            @else
                                <span class="font-body-sm text-body-sm text-on-surface-variant">0</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $m->disetujui }}</td>
                        <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $m->ditolak }}</td>
                        <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $m->poin }}</td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('keskul-admin.show', $m->MhswID) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                <span class="material-symbols-outlined text-base">fact_check</span>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan keskul.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($mahasiswa->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $mahasiswa->links() }}</div>
    @endif
</div>
@endsection
