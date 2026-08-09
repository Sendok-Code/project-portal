@extends('layouts.admin')

@section('title', 'Mahasiswa Pindahan (Program) - SIAKAD Admin')

@section('page-title', 'Mahasiswa Pindahan — Pindah Program')
@section('page-subtitle', 'Cari mahasiswa aktif untuk dipindahkan ke program lain (Reguler/Ekstensi dsb.) pada prodi yang sama')

@section('content')
<form method="GET" action="{{ route('mhsw-pindahan.program.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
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
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi / Program Saat Ini</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($hasil as $m)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->MhswID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->Nama }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $m->prodi->Nama ?? '-' }} / {{ $m->program->Nama ?? '-' }}</td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('mhsw-pindahan.program.edit', $m) }}" class="text-secondary font-label-sm text-label-sm hover:underline">Pindahkan &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada mahasiswa yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
