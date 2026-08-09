@extends('layouts.admin')

@section('title', ($aplikan->Nama ?? $aplikan->AplikanID) . ' - SIAKAD Admin')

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

@section('page-title', $aplikan->Nama ?? $aplikan->AplikanID)
@section('page-subtitle', $aplikan->AplikanID . ' · ' . ($aplikan->prodi->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('aplikan.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div x-data="{ statusOpen: {{ $errors->any() ? 'true' : 'false' }} }">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <div class="lg:col-span-2 bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Biodata Pendaftar</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program Studi</dt><dd class="font-body-md text-body-md">{{ $aplikan->prodi->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Program</dt><dd class="font-body-md text-body-md">{{ $aplikan->program->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Periode PMB</dt><dd class="font-body-md text-body-md">{{ $aplikan->pmbPeriod->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jalur Masuk</dt><dd class="font-body-md text-body-md">{{ $aplikan->jalurMasuk->Nama ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tempat, Tanggal Lahir</dt><dd class="font-body-md text-body-md">{{ $aplikan->TempatLahir ?? '-' }}, {{ optional($aplikan->TanggalLahir)->translatedFormat('d M Y') ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Jenis Kelamin</dt><dd class="font-body-md text-body-md">{{ $aplikan->Kelamin === 'L' ? 'Laki-laki' : ($aplikan->Kelamin === 'P' ? 'Perempuan' : '-') }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Asal Sekolah</dt><dd class="font-body-md text-body-md">{{ $aplikan->AsalSekolah ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">NISN</dt><dd class="font-body-md text-body-md">{{ $aplikan->NISN ?: '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Email</dt><dd class="font-body-md text-body-md">{{ $aplikan->Email ?? '-' }}</dd></div>
                <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Handphone</dt><dd class="font-body-md text-body-md">{{ $aplikan->Handphone ?? '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="font-label-sm text-label-sm text-on-surface-variant">Alamat</dt><dd class="font-body-md text-body-md">{{ $aplikan->Alamat ?? '-' }}</dd></div>
            </dl>

            @if ($aplikan->pmb)
                <div class="mt-6 pt-6 border-t border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface mb-2">Sudah menjadi kandidat PMB</h4>
                    <a href="{{ route('pmb.show', $aplikan->pmb) }}" class="text-secondary font-label-md text-label-md hover:underline inline-flex items-center gap-1">
                        Lihat data PMB {{ $aplikan->pmb->PMBID }} <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="space-y-gutter">
            <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">Status</h3>
                    <button type="button" @click="statusOpen = true" class="text-secondary font-label-sm text-label-sm hover:underline">Ubah</button>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-700 border border-blue-100">{{ $aplikan->statusAplikan->Nama ?? $aplikan->StatusAplikanID }}</span>
            </div>

            <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
                <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Status</h3>
                </div>
                <div class="p-card-padding space-y-3">
                    @forelse ($aplikan->riwayatStatus->sortByDesc('TanggalBuat') as $riwayat)
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary text-lg mt-0.5">history</span>
                            <div>
                                <div class="font-label-md text-label-md">{{ $riwayat->status->Nama ?? $riwayat->StatusAplikanID }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ optional($riwayat->TanggalBuat)->translatedFormat('d M Y H:i') ?? '-' }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat perubahan status.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <x-modal show="statusOpen" title="Ubah Status Aplikan" max-width="max-w-md">
        <form method="POST" action="{{ route('aplikan.status', $aplikan) }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <x-form.select name="StatusAplikanID" label="Status Baru" :options="$statusAplikan->pluck('Nama', 'StatusAplikanID')" :selected="$aplikan->StatusAplikanID" required />
            <x-form.input name="Catatan" label="Catatan (opsional)" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="statusOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Status</button>
            </div>
        </form>
    </x-modal>
</div>
@endsection
