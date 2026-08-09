@extends('layouts.admin')

@section('title', 'KRS - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');
@endphp

@section('page-title', 'Kartu Rencana Studi (KRS)')
@section('page-subtitle', 'Tahun Akademik ' . $tahunId . ' · ' . $totalSks . ' SKS diambil')

@php
    $locked = $khs && $khs->KonfirmasiKRS === 'Y';
    $disetujui = $khs && $khs->SetujuPA === 'Y';
    $ditolak = $khs && ! $locked && ! $disetujui && filled($khs->SetujuPA);
@endphp

@section('content')
    <form method="GET" action="{{ route('krs.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
            <input type="text" name="TahunID" value="{{ $tahunId }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Tampilkan</button>
    </form>

    @if ($tahun && ! $tahun->krsWindowOpen())
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 text-yellow-800 p-4 mb-gutter font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-lg align-middle">schedule</span>
            Di luar jadwal pengisian/perubahan KRS. Perubahan KRS tidak dapat dilakukan saat ini.
        </div>
    @endif

    @if ($disetujui)
        <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 mb-gutter font-body-sm text-body-sm flex items-center justify-between">
            <span><span class="material-symbols-outlined text-lg align-middle">check_circle</span> KRS Anda sudah disetujui oleh dosen PA.@if ($khs->MaxSKS) Maksimum SKS: {{ $khs->MaxSKS }}.@endif</span>
        </div>
    @elseif ($locked)
        <div class="rounded-xl border border-blue-200 bg-blue-50 text-blue-800 p-4 mb-gutter font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-lg align-middle">hourglass_top</span>
            KRS sudah dikonfirmasi dan menunggu validasi dosen Penasehat Akademik. KRS tidak dapat diubah selama menunggu validasi.
        </div>
    @elseif ($ditolak)
        <div class="rounded-xl border border-red-200 bg-red-50 text-red-800 p-4 mb-gutter font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-lg align-middle">cancel</span>
            KRS Anda ditolak oleh dosen PA. Alasan: {{ $khs->Alasan ?: '-' }}. Silakan perbaiki KRS dan konfirmasi ulang.
        </div>
    @endif

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest flex items-center justify-between">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Mata Kuliah Diambil ({{ $krs->count() }})</h3>
            @if ($khs && $krs->isNotEmpty() && ! $locked && ! $disetujui)
                <form method="POST" action="{{ route('krs.confirm') }}" onsubmit="return confirm('Konfirmasi KRS ini dan kirim ke dosen PA untuk divalidasi?');">
                    @csrf
                    <input type="hidden" name="TahunID" value="{{ $tahunId }}">
                    <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">Konfirmasi KRS</button>
                </form>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kehadiran</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($krs as $k)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $k->mataKuliah->Nama ?? $k->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $k->dosen->Nama ?? 'Belum ditentukan' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $k->SKS }}</td>
                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('krs.presensi', $k) }}" class="font-body-sm text-body-sm hover:underline {{ $k->Presensi < 60 ? 'text-error' : 'text-secondary' }}">{{ $k->Presensi }}%</a>
                            </td>
                            <td class="py-3 px-6 text-center">
                                @if ($k->Final === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Nilai Final</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Berjalan</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                @if ($k->Final !== 'Y' && $k->Sah !== 'Y' && ! $locked && ! $disetujui)
                                    <form method="POST" action="{{ route('krs.destroy', $k) }}" onsubmit="return confirm('Hapus mata kuliah ini dari KRS?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mata kuliah diambil untuk tahun ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @unless ($locked || $disetujui)
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Kelas Tersedia</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">SKS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kuota</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jadwalTersedia as $j)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6">
                                <div class="font-label-md text-label-md">{{ $j->mataKuliah->Nama ?? $j->Nama }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->MKKode }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->dosen->Nama ?? 'Belum ditentukan' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->SKS }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->JumlahMhswKRS }}/{{ $j->Kapasitas }}</td>
                            <td class="py-3 px-6 text-right">
                                <form method="POST" action="{{ route('krs.store') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="JadwalID" value="{{ $j->JadwalID }}">
                                    <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">Ambil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada kelas tersedia untuk prodi Anda pada tahun ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endunless
@endsection
