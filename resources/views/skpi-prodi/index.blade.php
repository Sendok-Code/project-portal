@extends('layouts.admin')

@section('title', 'Teks SKPI Program Studi - SIAKAD Admin')

@section('page-title', 'Teks SKPI Program Studi')
@section('page-subtitle', 'Naskah kompetensi/kualifikasi lulusan per program studi untuk SKPI')

@section('content')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Program Studi</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($prodi as $p)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $p->Nama }}</td>
                        <td class="py-3 px-6 text-center">
                            @if ($terisi->has($p->ProdiID))
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Terisi</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">Belum Diisi</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right">
                            <a href="{{ route('skpi-prodi.edit', $p) }}" class="text-secondary font-label-sm text-label-sm hover:underline">Kelola &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
