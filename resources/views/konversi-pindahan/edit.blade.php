@extends('layouts.admin')

@section('title', 'Konversi Nilai: ' . $mhsw->Nama . ' - SIAKAD Admin')

@section('page-title', 'Konversi Nilai Pindahan')
@section('page-subtitle', $mhsw->Nama . ' (' . $mhsw->MhswID . ') · ' . ($mhsw->prodi->Nama ?? '-'))

@section('page-actions')
<a href="{{ route('konversi-pindahan.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div x-data="{ addOpen: false }">

@if ($mhsw->KonversiNilai == 1)
    <div class="mb-gutter rounded-lg border border-green-200 bg-green-50 text-green-800 p-4 font-body-sm text-body-sm">
        Konversi nilai mahasiswa ini sudah difinalisasi dan terkunci — tidak dapat lagi ditambah/diubah.
    </div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">MK Setara (Lokal)</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Asal (Kode/Nama/Grade)</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Grade Lokal</th>
                    @if ($mhsw->KonversiNilai != 1)
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($konversi as $krs)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->TahunID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->Nama }} <span class="text-on-surface-variant">({{ $krs->MKKode }})</span></td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $krs->SetaraKode }} — {{ $krs->SetaraNama }} ({{ $krs->SetaraGrade }})</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $krs->GradeNilai }}</td>
                        @if ($mhsw->KonversiNilai != 1)
                            <td class="py-3 px-6 text-right">
                                <form method="POST" action="{{ route('konversi-pindahan.destroy', $krs) }}" onsubmit="return confirm('Hapus baris konversi ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-error font-label-sm text-label-sm hover:underline">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mata kuliah konversi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($mhsw->KonversiNilai != 1)
    <div class="flex gap-3 mb-gutter">
        <button type="button" @click="addOpen = true" class="flex items-center gap-2 px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
            <span class="material-symbols-outlined text-lg">add</span>
            Tambah Mata Kuliah Konversi
        </button>
        @if ($konversi->isNotEmpty())
            <form method="POST" action="{{ route('konversi-pindahan.finalisasi', $mhsw) }}" onsubmit="return confirm('Finalisasi akan mengunci konversi nilai ini. Lanjutkan?');">
                @csrf @method('PUT')
                <button type="submit" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Finalisasi &amp; Kunci</button>
            </form>
        @endif
    </div>

    <div x-show="addOpen" x-cloak class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-2xl">
        <h3 class="font-title-md text-title-md mb-4">Tambah Mata Kuliah Konversi</h3>
        <form method="POST" action="{{ route('konversi-pindahan.store', $mhsw) }}" class="space-y-4">
            @csrf
            <x-form.input name="TahunID" label="Tahun Diakui" :value="old('TahunID')" placeholder="mis. 20231" required />
            <x-form.select name="MKID" label="Mata Kuliah Setara (Lokal)" :options="$mataKuliah->pluck('Nama', 'MKID')" :selected="old('MKID')" required />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="SetaraKode" label="Kode MK Asal" :value="old('SetaraKode')" required />
                <x-form.input name="SetaraGrade" label="Grade Asal" :value="old('SetaraGrade')" />
            </div>
            <x-form.input name="SetaraNama" label="Nama MK Asal" :value="old('SetaraNama')" required />
            <x-form.select name="NilaiID" label="Grade Lokal (Konversi)" :options="$nilai->pluck('Nama', 'NilaiID')" :selected="old('NilaiID')" required />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="addOpen = false" class="px-5 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
            </div>
        </form>
    </div>
@endif
</div>
@endsection
