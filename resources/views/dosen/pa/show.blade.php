@extends('layouts.admin')

@section('title', 'Validasi KRS: ' . $mhsw->Nama . ' - SIAKAD Dosen')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
        ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
        ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => true],
        ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
        ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
        ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
        ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => false],
    ];
    $portalName = 'SIAKAD Dosen';
    $userName = $dosen->Nama ?? $dosen->Login;
    $userRole = $dosen->prodi->Nama ?? 'Dosen';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('dosen.logout');
@endphp

@section('page-title', 'Validasi KRS: ' . $mhsw->Nama)
@section('page-subtitle', $mhsw->MhswID . ' · Tahun Akademik ' . $khs->TahunID)

@section('page-actions')
<a href="{{ route('dosen.pa.index', ['TahunID' => $khs->TahunID]) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Prodi</dt><dd class="font-body-md text-body-md">{{ $mhsw->prodi->Nama ?? '-' }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Total SKS Diambil</dt><dd class="font-body-md text-body-md">{{ $krs->sum('SKS') }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">IP Kumulatif</dt><dd class="font-body-md text-body-md">{{ number_format((float) $mhsw->IPK, 2) }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Status</dt>
                <dd class="font-body-md text-body-md">
                    @if ($khs->SetujuPA === 'Y')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Disetujui</span>
                    @elseif ($khs->KonfirmasiKRS === 'Y')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Menunggu Validasi</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Belum Konfirmasi</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Daftar Matakuliah pada KRS</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Matakuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($krs as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->MKKode }}</td>
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $k->mataKuliah->Nama ?? $k->Nama }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->SKS }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->dosen->Nama ?? 'Belum ditentukan' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mata kuliah di KRS.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container-low font-label-md text-label-md">
                        <td colspan="2" class="py-3 px-6 text-right">Total SKS:</td>
                        <td class="py-3 px-6 text-center">{{ $krs->sum('SKS') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Validasi / Tolak KRS</h3>
        <form method="POST" action="{{ route('dosen.pa.update', $khs) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="Status" label="Keputusan" :options="['Y' => 'Setujui KRS', 'N' => 'Tolak KRS']" :selected="old('Status')" required />
                <x-form.input name="MaxSKS" label="Override Maksimum SKS (opsional, maks. 24)" type="number" :value="old('MaxSKS', $khs->MaxSKS)" />
            </div>
            <x-form.textarea name="Alasan" label="Alasan (wajib jika menolak)" :value="old('Alasan', $khs->Alasan)" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Keputusan</button>
            </div>
        </form>
    </div>
@endsection
