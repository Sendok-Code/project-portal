@extends('layouts.admin')

@section('title', 'Pengurusan Status Mahasiswa - SIAKAD Admin')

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

@section('page-title', 'Pengurusan Status Mahasiswa')
@section('page-subtitle', number_format($riwayat->total()) . ' riwayat perubahan status (aktif, nonaktif, DO, lulus, dsb.)')

@section('page-actions')
<a href="{{ route('status-mhsw.create') }}" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
    <span class="material-symbols-outlined text-lg">add</span>
    Ubah Status Mahasiswa
</a>
@endsection

@section('content')
<div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
    <a href="{{ route('mahasiswa.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Data Mahasiswa</a>
    <a href="{{ route('status-cuti.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Cuti Akademik</a>
    <a href="{{ route('status-mhsw.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Status Mahasiswa</a>
</div>

<form method="GET" action="{{ route('status-mhsw.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-48">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIM</label>
        <input type="text" name="MhswID" value="{{ request('MhswID') }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
    </div>
    <div class="w-56">
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status Baru</label>
        <select name="StatusMhswID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
            <option value="">Semua Status</option>
            @foreach ($statusMhsw as $s)
                <option value="{{ $s->StatusMhswID }}" @selected(request('StatusMhswID') === $s->StatusMhswID)>{{ $s->Nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    @if (request()->hasAny(['MhswID', 'StatusMhswID']))
        <a href="{{ route('status-mhsw.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM / Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status Lama &rarr; Baru</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">No. SK</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($riwayat as $r)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6">
                            <div class="font-label-md text-label-md">{{ $r->mahasiswa->Nama ?? '-' }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $r->MhswID }}</div>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->TahunID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->statusLama->Nama ?? $r->StatusMhswLama }} &rarr; {{ $r->statusBaru->Nama ?? $r->StatusMhswID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $r->SK ?: '-' }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ optional($r->Tanggal)->translatedFormat('d M Y') ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat perubahan status.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($riwayat->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $riwayat->links() }}</div>
    @endif
</div>
@endsection
