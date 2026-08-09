@extends('layouts.admin')

@section('title', 'Jadwal Kelas - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => true],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
    $hari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
@endphp

@section('page-title', 'Jadwal Kelas')
@section('page-subtitle', number_format($jadwal->total()) . ' kelas terjadwal')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Jadwal
</button>
@endsection

@section('content')
@if ($errors->any() && old('MKID'))
    <div x-init="createOpen = true"></div>
@endif

    <div class="flex bg-surface-container-low p-1 rounded-lg mb-gutter w-fit">
        <a href="{{ route('matakuliah.index') }}" class="px-4 py-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface">Mata Kuliah</a>
        <a href="{{ route('jadwal.index') }}" class="px-4 py-1.5 bg-white shadow-sm rounded-md font-label-sm text-label-sm">Jadwal Kelas</a>
    </div>

    <form method="GET" action="{{ route('jadwal.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="w-40">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun</label>
            <select name="TahunID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Tahun</option>
                @foreach ($tahun as $t)
                    <option value="{{ $t->TahunID }}" @selected(request('TahunID') === $t->TahunID)>{{ $t->TahunID }} - {{ $t->Nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
            <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Prodi</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Dosen</label>
            <select name="DosenID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Dosen</option>
                @foreach ($dosen as $d)
                    <option value="{{ $d->Login }}" @selected(request('DosenID') === $d->Login)>{{ $d->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['TahunID', 'ProdiID', 'DosenID']))
            <a href="{{ route('jadwal.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jadwal</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dosen</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Kuota</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($jadwal as $j)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('jadwal.show', $j) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $j->mataKuliah->Nama ?? $j->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $j->MKKode }} · {{ $j->TahunID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $hari[$j->HariID] ?? '-' }}, {{ $j->JamMulai?->format('H:i') }}-{{ $j->JamSelesai?->format('H:i') }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $j->dosen->Nama ?? 'Belum ditentukan' }}</td>
                            <td class="py-3 px-6 text-center font-body-md text-body-md">{{ $j->JumlahMhswKRS }}/{{ $j->Kapasitas }}</td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('jadwal.destroy', $j) }}" onsubmit="return confirm('Nonaktifkan jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Jadwal: {{ $j->mataKuliah->Nama ?? $j->Nama }}" max-width="max-w-xl">
                                    <form method="POST" action="{{ route('jadwal.update', $j) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="NamaKelas" label="Nama Kelas" :value="$j->NamaKelas" />
                                            <x-form.select name="DosenID" label="Dosen Pengampu" :options="$dosen->pluck('Nama', 'Login')" :selected="$j->DosenID" />
                                            <x-form.select name="HariID" label="Hari" :options="$hari" :selected="$j->HariID" required />
                                            <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="$j->Kapasitas" required />
                                            <x-form.input name="JamMulai" label="Jam Mulai" type="time" :value="$j->JamMulai?->format('H:i')" required />
                                            <x-form.input name="JamSelesai" label="Jam Selesai" type="time" :value="$j->JamSelesai?->format('H:i')" required />
                                            <x-form.input name="RuangID" label="Ruang" :value="$j->RuangID" />
                                        </div>
                                        <div>
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-2">Bobot Penilaian (%) — total idealnya 100</h4>
                                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                                <x-form.input name="Tugas1" label="Tugas" type="number" step="0.01" :value="$j->Tugas1" />
                                                <x-form.input name="Presensi" label="Presensi" type="number" step="0.01" :value="$j->Presensi" />
                                                <x-form.input name="UTS" label="UTS" type="number" step="0.01" :value="$j->UTS" />
                                                <x-form.input name="UAS" label="UAS" type="number" step="0.01" :value="$j->UAS" />
                                            </div>
                                        </div>
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada jadwal kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jadwal->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $jadwal->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Jadwal Kelas" max-width="max-w-xl">
        <form method="POST" action="{{ route('jadwal.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select name="MKID" label="Mata Kuliah" :options="$mataKuliah->pluck('Nama', 'MKID')" :selected="old('MKID')" required />
                <x-form.select name="TahunID" label="Tahun Akademik" :options="$tahun->pluck('TahunID', 'TahunID')" :selected="old('TahunID')" required />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
                <x-form.input name="NamaKelas" label="Nama Kelas" :value="old('NamaKelas')" />
                <x-form.select name="DosenID" label="Dosen Pengampu" :options="$dosen->pluck('Nama', 'Login')" :selected="old('DosenID')" />
                <x-form.select name="HariID" label="Hari" :options="$hari" :selected="old('HariID')" required />
                <x-form.input name="JamMulai" label="Jam Mulai" type="time" :value="old('JamMulai', '08:00')" required />
                <x-form.input name="JamSelesai" label="Jam Selesai" type="time" :value="old('JamSelesai', '09:40')" required />
                <x-form.input name="SKS" label="SKS" type="number" :value="old('SKS')" required />
                <x-form.input name="Kapasitas" label="Kapasitas" type="number" :value="old('Kapasitas', 40)" required />
                <x-form.input name="RuangID" label="Ruang" :value="old('RuangID')" />
            </div>
            <div>
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-2">Bobot Penilaian (%) — total idealnya 100</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <x-form.input name="Tugas1" label="Tugas" type="number" step="0.01" :value="old('Tugas1', 20)" />
                    <x-form.input name="Presensi" label="Presensi" type="number" step="0.01" :value="old('Presensi', 10)" />
                    <x-form.input name="UTS" label="UTS" type="number" step="0.01" :value="old('UTS', 30)" />
                    <x-form.input name="UAS" label="UAS" type="number" step="0.01" :value="old('UAS', 40)" />
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Jadwal</button>
            </div>
        </form>
    </x-modal>
@endsection
