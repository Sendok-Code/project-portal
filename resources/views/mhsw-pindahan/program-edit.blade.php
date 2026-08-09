@extends('layouts.admin')

@section('title', 'Pindah Program: ' . $mhsw->Nama . ' - SIAKAD Admin')

@section('page-title', 'Pindah Program')
@section('page-subtitle', $mhsw->Nama . ' (' . $mhsw->MhswID . ') · ' . ($mhsw->prodi->Nama ?? '-') . ' / ' . ($mhsw->program->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('mhsw-pindahan.program.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
        Pindah program (tanpa ganti NIM) mengharuskan setiap KRS aktif dipetakan ke kelas yang setara pada program tujuan. Pilih program tujuan terlebih dahulu, lalu petakan setiap mata kuliah ke kelas penggantinya.
    </div>

    <form method="GET" action="{{ route('mhsw-pindahan.program.edit', $mhsw) }}" class="flex flex-wrap gap-3 items-end mb-4">
        <div class="w-72">
            <x-form.select name="ProgramID" label="Program Tujuan" :options="$program->pluck('Nama', 'ProgramID')" :selected="$targetProgramId" required />
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Pilih</button>
    </form>

    @if ($krsAktif->isEmpty())
        <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-4 font-body-sm text-body-sm text-on-surface-variant">
            Mahasiswa ini tidak memiliki KRS aktif (belum final) yang perlu dipetakan.
        </div>
    @elseif ($targetProgramId !== '')
        <form method="POST" action="{{ route('mhsw-pindahan.program.store', $mhsw) }}" class="space-y-4">
            @csrf
            <input type="hidden" name="ProgramID" value="{{ $targetProgramId }}">
            <input type="hidden" name="TahunID" value="{{ $krsAktif->first()->TahunID }}">

            <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low">
                                <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                                <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">SKS</th>
                                <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kelas Pengganti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($krsAktif as $krs)
                                @php $opsi = $opsiJadwal[$krs->KRSID] ?? collect(); @endphp
                                <tr class="hover:bg-surface-container-lowest transition-colors">
                                    <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->Nama }} <span class="text-on-surface-variant">({{ $krs->MKKode }})</span></td>
                                    <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->SKS }}</td>
                                    <td class="py-3 px-6">
                                        @if ($opsi->isEmpty())
                                            <span class="font-body-sm text-body-sm text-error">Tidak ada kelas setara tersedia</span>
                                        @else
                                            <x-form.select :name="'Mapping['.$krs->KRSID.']'" label="" :options="$opsi->mapWithKeys(fn($j) => [$j->JadwalID => $j->NamaKelas.' — '.$j->DosenID.' ('.($j->JumlahMhswKRS ?? 0).'/'.$j->Kapasitas.')'])" required />
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Proses Pindah Program</button>
            </div>
        </form>
    @endif
</div>
@endsection
