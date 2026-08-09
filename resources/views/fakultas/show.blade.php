@extends('layouts.admin')

@section('title', $fakultas->Nama . ' - SIAKAD Admin')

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

@section('page-title', $fakultas->Nama)
@section('page-subtitle', $fakultas->FakultasID . ' · ' . $fakultas->NamaLengkap)

@section('page-actions')
<a href="{{ route('fakultas.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-gutter">
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Detail</h3>
        <dl class="space-y-3">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Dekan</dt><dd class="font-body-md text-body-md">{{ $fakultas->Pejabat ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jabatan</dt><dd class="font-body-md text-body-md">{{ $fakultas->Jabatan ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Wakil Dekan</dt><dd class="font-body-md text-body-md">{{ $fakultas->Wakil ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Alamat</dt><dd class="font-body-md text-body-md">{{ $fakultas->Alamat ?: '-' }}{{ $fakultas->Kota ? ', '.$fakultas->Kota : '' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Telepon / Fax</dt><dd class="font-body-md text-body-md">{{ $fakultas->Telepon ?: '-' }} / {{ $fakultas->Fax ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $fakultas->Email ?: '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Website</dt><dd class="font-body-md text-body-md">{{ $fakultas->Website ?: '-' }}</dd></div>
            @if ($fakultas->Keterangan)
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Keterangan</dt><dd class="font-body-md text-body-md">{{ $fakultas->Keterangan }}</dd></div>
            @endif
        </dl>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Program Studi ({{ $fakultas->prodi->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Prodi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jenjang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($fakultas->prodi as $p)
                    <tr>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->ProdiID }}</td>
                        <td class="py-3 px-6">
                            <a href="{{ route('prodi.show', $p) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $p->Nama }}</a>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->jenjang->Nama ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada program studi di fakultas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
</div>
@endsection
