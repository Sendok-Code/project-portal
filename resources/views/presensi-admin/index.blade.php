@extends('layouts.admin')

@section('title', 'Presensi Administrasi - SIAKAD Admin')

@section('page-title', 'Presensi Administrasi')
@section('page-subtitle', 'Cari kelas untuk mengelola sesi presensi (edit/hapus sesi, koreksi kehadiran)')

@section('page-actions')
<a href="{{ route('presensi-admin.rekap') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">summarize</span>
    Rekap Presensi
</a>
@endsection

@section('content')
<form method="GET" action="{{ route('presensi-admin.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-72">
        <x-form.input name="q" label="Cari Kelas (Nama MK / Kode / Dosen)" :value="$q" placeholder="Ketik nama mata kuliah, kode, atau login dosen..." />
    </div>
    <button type="submit" class="px-5 py-2 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Cari</button>
</form>

@if ($q !== '')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kelas</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($hasil as $j)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $j->Nama }} <span class="text-on-surface-variant">({{ $j->MKKode }})</span></td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->NamaKelas }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->dosen->Nama ?? $j->DosenID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->TahunID }}</td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('presensi-admin.show', $j) }}" class="text-secondary font-label-sm text-label-sm hover:underline">Kelola &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada kelas yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
