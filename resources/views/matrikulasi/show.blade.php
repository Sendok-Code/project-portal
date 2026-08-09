@extends('layouts.admin')

@section('title', 'Peserta Matrikulasi: ' . $matrikulasi->Nama . ' - SIAKAD Admin')

@section('page-title', $matrikulasi->Nama)
@section('page-subtitle', 'Tahun ' . $matrikulasi->TahunID . ' · ' . $matrikulasi->KapasitasSekarang . ' / ' . $matrikulasi->KapasitasMaksimum . ' peserta')

@section('page-actions')
<a href="{{ route('matrikulasi.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<form method="GET" action="{{ route('matrikulasi.show', $matrikulasi) }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
    <div class="w-72">
        <x-form.input name="q" label="Cari Mahasiswa Belum Terdaftar (NIM/Nama)" :value="$q" placeholder="Ketik NIM atau nama..." />
    </div>
    <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Cari</button>
</form>

@if ($q !== '')
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($hasil as $m)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->MhswID }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm">{{ $m->Nama }}</td>
                            <td class="py-3 px-6 text-right">
                                <form method="POST" action="{{ route('matrikulasi.peserta.store', $matrikulasi) }}">
                                    @csrf
                                    <input type="hidden" name="MhswID" value="{{ $m->MhswID }}">
                                    <button type="submit" class="text-secondary font-label-sm text-label-sm hover:underline">+ Tambahkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada mahasiswa yang cocok (atau sudah terdaftar di batch lain).</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Hadir</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nilai</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($matrikulasi->peserta as $p)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $p->MhswID }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $p->Nama }}</td>
                        <td class="py-3 px-6 text-center">
                            <form method="POST" action="{{ route('matrikulasi.peserta.hadir', $p) }}" class="inline-flex">
                                @csrf @method('PUT')
                                <select name="MatriHadir" onchange="this.form.submit()" class="px-2 py-1 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                                    <option value="N" @selected($p->MatriHadir === 'N')>Belum</option>
                                    <option value="Y" @selected($p->MatriHadir === 'Y')>Hadir</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-6">
                            <form method="POST" action="{{ route('matrikulasi.peserta.nilai', $p) }}" class="flex gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="MatriNilai" value="{{ $p->MatriNilai }}" class="w-20 px-2 py-1 border border-outline-variant rounded-lg font-body-sm text-body-sm" placeholder="mis. A">
                                <button type="submit" class="px-3 py-1 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Simpan</button>
                            </form>
                        </td>
                        <td class="py-3 px-6 text-right">
                            <form method="POST" action="{{ route('matrikulasi.peserta.destroy', $p) }}" onsubmit="return confirm('Keluarkan mahasiswa ini dari batch?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-error font-label-sm text-label-sm hover:underline">Keluarkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada peserta di batch ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
