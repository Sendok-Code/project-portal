@extends('layouts.admin')

@section('title', 'Rekap Presensi - SIAKAD Admin')

@section('page-title', 'Rekap Presensi')
@section('page-subtitle', $jadwal->count() . ' kelas')

@section('page-actions')
<a href="{{ route('presensi-admin.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<form method="GET" action="{{ route('presensi-admin.rekap') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-56">
        <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="request('ProdiID')" />
    </div>
    <div class="w-56">
        <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="request('ProgramID')" />
    </div>
    <div class="w-40">
        <x-form.input name="TahunID" label="Tahun" :value="request('TahunID')" placeholder="20231" />
    </div>
    <div class="w-40">
        <x-form.select name="HariID" label="Hari" :options="[0=>'Minggu',1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu']" :selected="request('HariID')" />
    </div>
    <button type="submit" class="px-5 py-2 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Filter</button>
    @if (request()->hasAny(['ProdiID','ProgramID','TahunID','HariID']))
        <a href="{{ route('presensi-admin.rekap') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
    @endif
</form>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Pertemuan</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">% Selesai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($jadwal as $j)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $j->Nama }} <span class="text-on-surface-variant">({{ $j->MKKode }}) · {{ $j->NamaKelas }}</span></td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->dosen->Nama ?? $j->DosenID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->TahunID }}</td>
                        <td class="py-3 px-6 text-center font-body-sm text-body-sm">{{ $j->Kehadiran }} / {{ $j->RencanaKehadiran }}</td>
                        <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $j->persenSelesai !== null ? $j->persenSelesai.'%' : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada kelas yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
