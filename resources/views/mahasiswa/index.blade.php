@extends('layouts.admin')

@section('title', 'Mahasiswa - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => true],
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

@section('page-title', 'Data Mahasiswa')
@section('page-subtitle', number_format($mahasiswa->total()) . ' mahasiswa terdaftar')

@section('page-actions')
<a href="{{ route('laporan-akademik.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Laporan Akademik</a>
<button type="button" @click="createOpen = true" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all active:scale-95">
    <span class="material-symbols-outlined text-lg">add</span>
    Tambah Mahasiswa
</button>
@endsection

@section('content')
@if ($errors->any() && old('MhswID'))
    <div x-init="createOpen = true"></div>
@endif

    <!-- Filters -->
    <form method="GET" action="{{ route('mahasiswa.index') }}" class="bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama atau NIM..." class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm focus:ring-2 focus:ring-secondary outline-none">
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
        <div class="w-44">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status</label>
            <select name="StatusMhswID" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white">
                <option value="">Semua Status</option>
                @foreach ($statusMhsw as $s)
                    <option value="{{ $s->StatusMhswID }}" @selected(request('StatusMhswID') === $s->StatusMhswID)>{{ $s->Nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Filter</button>
        @if (request()->hasAny(['q', 'ProdiID', 'StatusMhswID']))
            <a href="{{ route('mahasiswa.index') }}" class="px-5 py-2 text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors">Reset</a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">NIM &amp; Nama</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Prodi</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Angkatan</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($mahasiswa as $mhsw)
                        <tr class="hover:bg-surface-container-lowest transition-colors" x-data="{ editOpen: false }">
                            <td class="py-3 px-6">
                                <a href="{{ route('mahasiswa.show', $mhsw) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $mhsw->Nama }}</a>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $mhsw->MhswID }}</div>
                            </td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $mhsw->prodi->Nama ?? '-' }}</td>
                            <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $mhsw->TahunID ?: '-' }}</td>
                            <td class="py-3 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">{{ $mhsw->statusMhsw->Nama ?? $mhsw->StatusMhswID }}</span>
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="editOpen = true" class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('mahasiswa.destroy', $mhsw) }}" onsubmit="return confirm('Hapus data mahasiswa {{ $mhsw->Nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>

                                <!--
                                    The modal lives inside this <td> (not as a <tr> sibling) because
                                    browsers foster-parent any <div> found directly under <tbody>,
                                    yanking it out of the row's DOM subtree — which would break the
                                    Alpine x-data scope declared on this <tr>.
                                -->
                                <x-modal show="editOpen" title="Edit Mahasiswa: {{ $mhsw->Nama }}" max-width="max-w-2xl">
                                    <form method="POST" action="{{ route('mahasiswa.update', $mhsw) }}" class="space-y-4 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-form.input name="Nama" label="Nama Lengkap" :value="$mhsw->Nama" required />
                                            <x-form.input name="Email" label="Email" type="email" :value="$mhsw->Email" />
                                            <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="$mhsw->ProdiID" required />
                                            <x-form.select name="StatusMhswID" label="Status Mahasiswa" :options="$statusMhsw->pluck('Nama', 'StatusMhswID')" :selected="$mhsw->StatusMhswID" required />
                                            <x-form.select name="PenasehatAkademik" label="Dosen Penasehat Akademik" :options="$dosenPa->pluck('Nama', 'Login')" :selected="$mhsw->PenasehatAkademik" />
                                            <x-form.select name="KelasID" label="Kelas" :options="$kelas->pluck('Nama', 'KelasID')" :selected="$mhsw->KelasID" />
                                            <x-form.select name="Kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="$mhsw->Kelamin" />
                                            <x-form.input name="TanggalLahir" label="Tanggal Lahir" type="date" :value="optional($mhsw->TanggalLahir)->format('Y-m-d')" />
                                            <x-form.input name="TempatLahir" label="Tempat Lahir" :value="$mhsw->TempatLahir" />
                                            <x-form.input name="Kota" label="Kota" :value="$mhsw->Kota" />
                                            <x-form.input name="Telepon" label="Telepon" :value="$mhsw->Telepon" />
                                            <x-form.input name="Handphone" label="Handphone" :value="$mhsw->Handphone" />
                                        </div>
                                        <x-form.textarea name="Alamat" label="Alamat" :value="$mhsw->Alamat" />
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="editOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($mahasiswa->hasPages())
            <div class="p-4 bg-surface-container-low border-t border-outline-variant">
                {{ $mahasiswa->links() }}
            </div>
        @endif
    </div>

    <!-- Create Modal -->
    <x-modal show="createOpen" title="Tambah Mahasiswa Baru" max-width="max-w-2xl">
        <form method="POST" action="{{ route('mahasiswa.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input name="MhswID" label="NIM" :value="old('MhswID')" required />
                <x-form.input name="Login" label="Login" :value="old('Login')" required />
                <x-form.input name="password" label="Kata Sandi Awal" type="password" required />
                <x-form.input name="Nama" label="Nama Lengkap" :value="old('Nama')" required />
                <x-form.select name="ProdiID" label="Program Studi" :options="$prodi->pluck('Nama', 'ProdiID')" :selected="old('ProdiID')" required />
                <x-form.select name="ProgramID" label="Program" :options="$program->pluck('Nama', 'ProgramID')" :selected="old('ProgramID')" />
                <x-form.select name="StatusMhswID" label="Status Mahasiswa" :options="$statusMhsw->pluck('Nama', 'StatusMhswID')" :selected="old('StatusMhswID')" required />
                <x-form.select name="StatusAwalID" label="Status Awal" :options="$statusAwal->pluck('Nama', 'StatusAwalID')" :selected="old('StatusAwalID')" />
                <x-form.select name="Agama" label="Agama" :options="$agama->pluck('Nama', 'Agama')" :selected="old('Agama')" />
                <x-form.input name="TahunID" label="Tahun Angkatan" :value="old('TahunID')" />
                <x-form.input name="TanggalMasuk" label="Tanggal Masuk" type="date" :value="old('TanggalMasuk')" required />
                <x-form.select name="Kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="old('Kelamin')" />
                <x-form.input name="TempatLahir" label="Tempat Lahir" :value="old('TempatLahir')" />
                <x-form.input name="TanggalLahir" label="Tanggal Lahir" type="date" :value="old('TanggalLahir')" />
                <x-form.input name="Kota" label="Kota" :value="old('Kota')" />
                <x-form.input name="Telepon" label="Telepon" :value="old('Telepon')" />
                <x-form.input name="Handphone" label="Handphone" :value="old('Handphone')" />
                <x-form.input name="Email" label="Email" type="email" :value="old('Email')" />
            </div>
            <x-form.textarea name="Alamat" label="Alamat" :value="old('Alamat')" />
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="createOpen = false" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Mahasiswa</button>
            </div>
        </form>
    </x-modal>
@endsection
