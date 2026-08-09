@extends('layouts.admin')

@section('title', 'Presensi: ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' - SIAKAD Admin')

@section('page-title', 'Presensi: ' . ($jadwal->mataKuliah->Nama ?? $jadwal->Nama))
@section('page-subtitle', $jadwal->MKKode . ' · ' . $jadwal->NamaKelas . ' · ' . $jadwal->TahunID . ' · ' . $sesi->count() . ' pertemuan tercatat')

@section('page-actions')
<a href="{{ route('presensi-admin.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('presensi-admin.store', $jadwal) }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap items-end gap-3">
        @csrf
        <div class="w-44">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal Pertemuan</label>
            <input type="date" name="Tanggal" required class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <div class="w-36">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tipe</label>
            <select name="Tipe" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                <option value="KULIAH">Kuliah</option>
                <option value="UTS">UTS</option>
                <option value="UAS">UAS</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md hover:elevation-1 transition-all">
            Tambah Pertemuan {{ $sesi->count() + 1 }}
        </button>
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-24">Pertemuan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tipe</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($sesi as $s)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="py-3 px-6 text-center font-label-md text-label-md">{{ $s->Pertemuan }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tanggal?->translatedFormat('d M Y') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $s->Tipe }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('presensi-admin.session.edit', [$jadwal, $s]) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:elevation-1 transition-all">
                                        <span class="material-symbols-outlined text-base">edit</span>
                                        Kelola
                                    </a>
                                    <form method="POST" action="{{ route('presensi-admin.session.destroy', [$jadwal, $s]) }}" onsubmit="return confirm('Hapus sesi presensi pertemuan {{ $s->Pertemuan }}? Data kehadiran mahasiswa pada sesi ini akan ikut terhapus.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada pertemuan tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
