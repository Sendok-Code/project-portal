@extends('layouts.admin')

@section('title', 'Kelola Sesi Pertemuan ' . $presensi->Pertemuan . ' - SIAKAD Admin')

@section('page-title', 'Kelola Sesi Pertemuan ' . $presensi->Pertemuan)
@section('page-subtitle', ($jadwal->mataKuliah->Nama ?? $jadwal->Nama) . ' · ' . $presensi->Tanggal?->translatedFormat('d M Y'))

@section('page-actions')
<a href="{{ route('presensi-admin.show', $jadwal) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">arrow_back</span>
    Kembali
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-title-md text-title-md mb-4">Detail Sesi</h3>
    <form method="POST" action="{{ route('presensi-admin.session.update', [$jadwal, $presensi]) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @csrf @method('PUT')
        <x-form.input name="Pertemuan" label="Pertemuan Ke" type="number" :value="old('Pertemuan', $presensi->Pertemuan)" required />
        <x-form.input name="Tanggal" label="Tanggal" type="date" :value="old('Tanggal', $presensi->Tanggal?->toDateString())" required />
        <x-form.select name="Tipe" label="Tipe" :options="['KULIAH' => 'Kuliah', 'UTS' => 'UTS', 'UAS' => 'UAS']" :selected="old('Tipe', $presensi->Tipe)" required />
        <x-form.input name="DosenID" label="Dosen (Login)" :value="old('DosenID', $presensi->DosenID)" />
        <div class="sm:col-span-2">
            <x-form.textarea name="Catatan" label="Catatan / Materi" :value="old('Catatan', $presensi->Catatan)" rows="2" />
        </div>
        <div class="sm:col-span-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Detail Sesi</button>
        </div>
    </form>
</div>

<form method="POST" action="{{ route('presensi-admin.session.mhsw', [$jadwal, $presensi]) }}">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap items-center gap-3">
        <span class="font-label-sm text-label-sm text-on-surface-variant">Set semua ke:</span>
        <select id="set-all" class="px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
            <option value="">— pilih status —</option>
            @foreach ($jenisPresensi as $jp)
                <option value="{{ $jp->JenisPresensiID }}">{{ $jp->Nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM &amp; Nama</th>
                        <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-48">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($roster as $row)
                        <tr>
                            <td class="py-2 px-6">
                                <div class="font-label-md text-label-md">{{ $row->mahasiswa->Nama ?? '-' }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $row->MhswID }}</div>
                            </td>
                            <td class="py-2 px-4">
                                <select name="status[{{ $row->PresensiMhswID }}]" class="presensi-status w-full px-3 py-1.5 border border-outline-variant rounded-lg font-body-sm text-body-sm">
                                    @foreach ($jenisPresensi as $jp)
                                        <option value="{{ $jp->JenisPresensiID }}" {{ $row->JenisPresensiID === $jp->JenisPresensiID ? 'selected' : '' }}>{{ $jp->Nama }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada mahasiswa yang KRS di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($roster->isNotEmpty())
        <div class="flex justify-end mt-gutter">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Presensi</button>
        </div>
    @endif
</form>

<script>
    document.getElementById('set-all').addEventListener('change', function (e) {
        if (!e.target.value) return;
        document.querySelectorAll('.presensi-status').forEach(function (select) {
            select.value = e.target.value;
        });
    });
</script>
@endsection
