@extends('layouts.admin')

@section('title', 'Konversi Nilai Pindahan - SIAKAD Admin')

@section('page-title', 'Konversi Nilai Pindahan')
@section('page-subtitle', 'Cari mahasiswa pindahan untuk memasukkan nilai konversi dari asal institusi')

@section('content')
<form method="GET" action="{{ route('konversi-pindahan.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-72">
        <x-form.input name="q" label="Cari NIM / Nama" :value="$q" placeholder="Ketik NIM atau nama mahasiswa..." />
    </div>
    <button type="submit" class="px-5 py-2 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Cari</button>
</form>

@if ($q !== '')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status Awal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Konversi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($hasil as $m)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->MhswID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->Nama }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $m->statusAwal->Nama ?? $m->StatusAwalID }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($m->KonversiNilai == 1)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Terkunci</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Final</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('konversi-pindahan.edit', $m) }}" class="text-secondary font-label-sm text-label-sm hover:underline">Kelola &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada mahasiswa pindahan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
