@extends('layouts.admin')

@section('title', 'Tahun Akademik - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => false],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Tahun Akademik')
@section('page-subtitle', number_format($tahun->total()) . ' periode akademik — jendela waktu KRS, UTS/UAS, dan pembayaran per Prodi/Program')

@section('page-actions')
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Tahun Akademik
</button>
@endsection

@section('content')
@if ($errors->any() && old('TahunID'))
    <div x-init="createOpen = true"></div>
@endif


    <form method="GET" action="{{ route('tahun.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari Tahun</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="20241..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none">
        </div>
        <div class="w-56">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Prodi</label>
            <select name="ProdiID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Prodi</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->ProdiID }}" @selected(request('ProdiID') === $p->ProdiID)>{{ $p->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
    </form>

    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tahun</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi / Program</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jendela KRS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jendela UTS / UAS</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($tahun as $t)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6 font-label-md text-label-md">{{ $t->TahunID }}<div class="font-body-sm text-body-sm text-on-surface-variant">{{ $t->Nama }}</div></td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $t->prodi->Nama ?? $t->ProdiID }}<div class="text-xs">{{ $t->program->Nama ?? '-' }}</div></td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ optional($t->TglKRSOnlineMulai ?? $t->TglKRSMulai)->format('d/m/Y') ?: '-' }}
                                &rarr;
                                {{ optional($t->TglUbahKRSSelesai ?? ($t->TglKRSOnlineSelesai ?? $t->TglKRSSelesai))->format('d/m/Y') ?: '-' }}
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                UTS: {{ optional($t->TglUTSMulai)->format('d/m') ?: '-' }}&ndash;{{ optional($t->TglUTSSelesai)->format('d/m') ?: '-' }}<br>
                                UAS: {{ optional($t->TglUASMulai)->format('d/m') ?: '-' }}&ndash;{{ optional($t->TglUASSelesai)->format('d/m') ?: '-' }}
                            </td>
                            <td class="py-3 px-6 text-center">
                                @if ($t->NA === 'Y')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Nonaktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">Aktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('tahun.destroy', $t) }}" onsubmit="return confirm('Nonaktifkan tahun akademik {{ $t->TahunID }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Nonaktifkan">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>

                                <x-modal show="editOpen" title="Edit Tahun Akademik: {{ $t->TahunID }}" max-width="max-w-4xl">
                                    <form method="POST" action="{{ route('tahun.update', $t) }}" class="space-y-5 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <x-form.input name="TahunID" label="Kode Tahun" :value="$t->TahunID" required />
                                            <x-form.input name="Nama" label="Nama Periode" :value="$t->Nama" required />
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$t->ProdiID" required />
                                            <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="$t->ProgramID" />
                                            <x-form.input name="HanyaAngkatan" label="Hanya Angkatan" :value="$t->HanyaAngkatan" />
                                            <x-form.select name="NA" label="Status" :options="['N' => 'Aktif', 'Y' => 'Nonaktif']" :selected="$t->NA" />
                                        </div>

                                        <div class="border-t border-outline-variant pt-4">
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Perkuliahan</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-form.input name="TglKuliahMulai" label="Kuliah Mulai" type="date" :value="optional($t->TglKuliahMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglKuliahSelesai" label="Kuliah Selesai" type="date" :value="optional($t->TglKuliahSelesai)->format('Y-m-d')" />
                                            </div>
                                        </div>

                                        <div class="border-t border-outline-variant pt-4">
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Jendela KRS</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-form.input name="TglKRSMulai" label="KRS Mulai (BAA)" type="date" :value="optional($t->TglKRSMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglKRSSelesai" label="KRS Selesai (BAA)" type="date" :value="optional($t->TglKRSSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglKRSOnlineMulai" label="KRS Online Mulai" type="date" :value="optional($t->TglKRSOnlineMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglKRSOnlineSelesai" label="KRS Online Selesai" type="date" :value="optional($t->TglKRSOnlineSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglUbahKRSMulai" label="Ubah KRS Mulai" type="date" :value="optional($t->TglUbahKRSMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglUbahKRSSelesai" label="Ubah KRS Selesai" type="date" :value="optional($t->TglUbahKRSSelesai)->format('Y-m-d')" />
                                            </div>
                                        </div>

                                        <div class="border-t border-outline-variant pt-4">
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Ujian</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-form.input name="TglUTSMulai" label="UTS Mulai" type="date" :value="optional($t->TglUTSMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglUTSSelesai" label="UTS Selesai" type="date" :value="optional($t->TglUTSSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglUASMulai" label="UAS Mulai" type="date" :value="optional($t->TglUASMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglUASSelesai" label="UAS Selesai" type="date" :value="optional($t->TglUASSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglNilai" label="Batas Entri Nilai" type="date" :value="optional($t->TglNilai)->format('Y-m-d')" />
                                            </div>
                                        </div>

                                        <div class="border-t border-outline-variant pt-4">
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Pembayaran</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-form.input name="TglBayarMulai" label="Bayar Mulai" type="date" :value="optional($t->TglBayarMulai)->format('Y-m-d')" />
                                                <x-form.input name="TglBayarSelesai" label="Bayar Selesai" type="date" :value="optional($t->TglBayarSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglAutodebetSelesai" label="Autodebet Selesai" type="date" :value="optional($t->TglAutodebetSelesai)->format('Y-m-d')" />
                                                <x-form.input name="TglAutodebetSelesai2" label="Autodebet Selesai 2" type="date" :value="optional($t->TglAutodebetSelesai2)->format('Y-m-d')" />
                                                <x-form.input name="TglKembaliUangKuliah" label="Batas Kembali Uang Kuliah" type="date" :value="optional($t->TglKembaliUangKuliah)->format('Y-m-d')" />
                                            </div>
                                        </div>

                                        <div class="border-t border-outline-variant pt-4">
                                            <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Lain-lain</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-form.input name="TglCetakKSS1" label="Cetak KSS Tahap 1" type="date" :value="optional($t->TglCetakKSS1)->format('Y-m-d')" />
                                                <x-form.input name="TglCetakKSS2" label="Cetak KSS Tahap 2" type="date" :value="optional($t->TglCetakKSS2)->format('Y-m-d')" />
                                                <x-form.input name="TglAkhirKSS" label="Batas Akhir KSS" type="date" :value="optional($t->TglAkhirKSS)->format('Y-m-d')" />
                                                <x-form.input name="TglCuti" label="Batas Pengajuan Cuti" type="date" :value="optional($t->TglCuti)->format('Y-m-d')" />
                                                <x-form.input name="TglMundur" label="Batas Mengundurkan Diri" type="date" :value="optional($t->TglMundur)->format('Y-m-d')" />
                                                <x-form.select name="SP" label="Proses Surat Peringatan (SP)" :options="['N' => 'Tidak', 'Y' => 'Ya']" :selected="$t->SP" />
                                            </div>
                                        </div>

                                        <x-form.textarea name="Catatan" label="Catatan" :value="$t->Catatan" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data tahun akademik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tahun->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $tahun->links() }}</div>
        @endif
    </div>

    <x-modal show="createOpen" title="Tambah Tahun Akademik" max-width="max-w-4xl">
        <form method="POST" action="{{ route('tahun.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form.input name="TahunID" label="Kode Tahun" :value="old('TahunID')" placeholder="20261" required />
                <x-form.input name="Nama" label="Nama Periode" :value="old('Nama')" placeholder="Semester Ganjil 2026/2027" required />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
                <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" />
                <x-form.input name="HanyaAngkatan" label="Hanya Angkatan" :value="old('HanyaAngkatan')" />
            </div>

            <div class="border-t border-outline-variant pt-4">
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Perkuliahan</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TglKuliahMulai" label="Kuliah Mulai" type="date" :value="old('TglKuliahMulai')" />
                    <x-form.input name="TglKuliahSelesai" label="Kuliah Selesai" type="date" :value="old('TglKuliahSelesai')" />
                </div>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Jendela KRS</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TglKRSMulai" label="KRS Mulai (BAA)" type="date" :value="old('TglKRSMulai')" />
                    <x-form.input name="TglKRSSelesai" label="KRS Selesai (BAA)" type="date" :value="old('TglKRSSelesai')" />
                    <x-form.input name="TglKRSOnlineMulai" label="KRS Online Mulai" type="date" :value="old('TglKRSOnlineMulai')" />
                    <x-form.input name="TglKRSOnlineSelesai" label="KRS Online Selesai" type="date" :value="old('TglKRSOnlineSelesai')" />
                    <x-form.input name="TglUbahKRSMulai" label="Ubah KRS Mulai" type="date" :value="old('TglUbahKRSMulai')" />
                    <x-form.input name="TglUbahKRSSelesai" label="Ubah KRS Selesai" type="date" :value="old('TglUbahKRSSelesai')" />
                </div>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Ujian</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TglUTSMulai" label="UTS Mulai" type="date" :value="old('TglUTSMulai')" />
                    <x-form.input name="TglUTSSelesai" label="UTS Selesai" type="date" :value="old('TglUTSSelesai')" />
                    <x-form.input name="TglUASMulai" label="UAS Mulai" type="date" :value="old('TglUASMulai')" />
                    <x-form.input name="TglUASSelesai" label="UAS Selesai" type="date" :value="old('TglUASSelesai')" />
                    <x-form.input name="TglNilai" label="Batas Entri Nilai" type="date" :value="old('TglNilai')" />
                </div>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Pembayaran</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TglBayarMulai" label="Bayar Mulai" type="date" :value="old('TglBayarMulai')" />
                    <x-form.input name="TglBayarSelesai" label="Bayar Selesai" type="date" :value="old('TglBayarSelesai')" />
                    <x-form.input name="TglAutodebetSelesai" label="Autodebet Selesai" type="date" :value="old('TglAutodebetSelesai')" />
                    <x-form.input name="TglAutodebetSelesai2" label="Autodebet Selesai 2" type="date" :value="old('TglAutodebetSelesai2')" />
                    <x-form.input name="TglKembaliUangKuliah" label="Batas Kembali Uang Kuliah" type="date" :value="old('TglKembaliUangKuliah')" />
                </div>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-3">Lain-lain</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.input name="TglCetakKSS1" label="Cetak KSS Tahap 1" type="date" :value="old('TglCetakKSS1')" />
                    <x-form.input name="TglCetakKSS2" label="Cetak KSS Tahap 2" type="date" :value="old('TglCetakKSS2')" />
                    <x-form.input name="TglAkhirKSS" label="Batas Akhir KSS" type="date" :value="old('TglAkhirKSS')" />
                    <x-form.input name="TglCuti" label="Batas Pengajuan Cuti" type="date" :value="old('TglCuti')" />
                    <x-form.input name="TglMundur" label="Batas Mengundurkan Diri" type="date" :value="old('TglMundur')" />
                    <x-form.select name="SP" label="Proses Surat Peringatan (SP)" :options="['N' => 'Tidak', 'Y' => 'Ya']" :selected="old('SP')" />
                </div>
            </div>

            <x-form.textarea name="Catatan" label="Catatan" :value="old('Catatan')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Tahun Akademik</button>
            </div>
        </form>
    </x-modal>
@endsection
