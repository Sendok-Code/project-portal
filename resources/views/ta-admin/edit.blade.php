@extends('layouts.admin')

@section('title', 'Kelola TA: ' . ($ta->mahasiswa->Nama ?? $ta->MhswID) . ' - SIAKAD Admin')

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
    $dosenOptions = $dosen->pluck('Nama', 'Login');
@endphp

@section('page-title', $ta->mahasiswa->Nama ?? $ta->MhswID)
@section('page-subtitle', $ta->Judul)

@section('page-actions')
<div class="flex items-center gap-3" x-data="{ cetakOpen: false }">
    <div class="relative">
        <button type="button" @click="cetakOpen = !cetakOpen" class="flex items-center gap-2 px-6 py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">
            <span class="material-symbols-outlined text-lg">print</span>
            Cetak Dokumen
        </button>
        <div x-show="cetakOpen" x-cloak @click.outside="cetakOpen = false" class="absolute right-0 mt-2 w-72 bg-white rounded-lg elevation-2 border border-outline-variant py-2 z-10">
            <a href="{{ route('ta-dokumen.sk-penguji-proposal', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">SK Penguji Seminar Proposal</a>
            <a href="{{ route('ta-dokumen.sk-penguji-hasil', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">SK Penguji Seminar Hasil</a>
            <a href="{{ route('ta-dokumen.berita-acara-proposal', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Berita Acara Seminar Proposal</a>
            <a href="{{ route('ta-dokumen.berita-acara-hasil', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Berita Acara Seminar Hasil</a>
            <a href="{{ route('ta-dokumen.form-sk', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">SK Penunjukan Pembimbing</a>
            <a href="{{ route('ta-dokumen.surat-pengantar', $ta) }}" target="_blank" class="block px-4 py-2 font-body-sm text-body-sm hover:bg-surface-container-low">Surat Pengantar Penelitian</a>
        </div>
    </div>
    <a href="{{ route('ta-admin.index') }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</div>
@endsection

@section('content')
@if ($ta->Lulus === 'Y')
    <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 mb-gutter font-body-sm text-body-sm">
        TA ini sudah dinyatakan <b>Lulus</b> dengan nilai <b>{{ $ta->GradeNilai }}</b>. Data tidak dapat diubah lagi.
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter mb-gutter">
    {{-- Registrasi --}}
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Registrasi & Pembimbing Utama</h3>
        <form method="POST" action="{{ route('ta-admin.registrasi', $ta) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-form.select name="Status" label="Status Registrasi" :options="[0 => 'Menunggu Persetujuan', 1 => 'Disetujui', 2 => 'Ditolak']" :selected="$ta->Status" required :disabled="$ta->Lulus === 'Y'" />
            <x-form.select name="Pembimbing" label="Pembimbing 1 (Utama)" :options="$dosenOptions" :selected="$ta->Pembimbing" :disabled="$ta->Lulus === 'Y'" />
            <x-form.input name="NoSK" label="No. SK Pembimbing" :value="$ta->NoSK" :disabled="$ta->Lulus === 'Y'" />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="TglMulai" label="Tanggal Mulai" type="date" :value="$ta->TglMulai?->format('Y-m-d')" :disabled="$ta->Lulus === 'Y'" />
                <x-form.input name="TglSelesai" label="Batas Akhir" type="date" :value="$ta->TglSelesai?->format('Y-m-d')" :disabled="$ta->Lulus === 'Y'" />
            </div>
            @unless ($ta->Lulus === 'Y')
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan</button>
                </div>
            @endunless
        </form>
    </div>

    {{-- Pembimbing Pendamping --}}
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Pembimbing Pendamping</h3>
        <ul class="mb-4 space-y-2">
            @forelse ($ta->coAdvisors as $cd)
                <li class="flex items-center justify-between text-body-sm font-body-sm">
                    <span>{{ $cd->dosen->Nama ?? $cd->DosenID }}</span>
                    @unless ($ta->Lulus === 'Y')
                        <form method="POST" action="{{ route('ta-admin.dosen.destroy', $cd) }}" onsubmit="return confirm('Hapus pembimbing pendamping ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-error text-xs">Hapus</button>
                        </form>
                    @endunless
                </li>
            @empty
                <li class="text-body-sm font-body-sm text-on-surface-variant">Belum ada pembimbing pendamping.</li>
            @endforelse
        </ul>
        @unless ($ta->Lulus === 'Y')
            <form method="POST" action="{{ route('ta-admin.dosen.store', $ta) }}" class="flex gap-2">
                @csrf
                <input type="hidden" name="Tipe" value="0">
                <div class="flex-1"><x-form.select name="DosenID" label="Tambah Pembimbing" :options="$dosenOptions" /></div>
                <button type="submit" class="self-end px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Tambah</button>
            </form>
        @endunless
    </div>

    {{-- Seminar Proposal --}}
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Seminar Proposal</h3>
        <form method="POST" action="{{ route('ta-admin.ujian.update', ['jenis' => 'proposal', 'ta' => $ta]) }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.select name="Penguji" label="Penguji Utama" :options="$dosenOptions" :selected="$ta->PengujiProposal" :disabled="$ta->Lulus === 'Y'" required />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="Tanggal" label="Tanggal" type="date" :value="$ta->TglUjianProposal?->format('Y-m-d')" :disabled="$ta->Lulus === 'Y'" required />
                <x-form.input name="Jam" label="Jam" type="time" :value="$ta->JamUjianProposal" :disabled="$ta->Lulus === 'Y'" required />
            </div>
            @unless ($ta->Lulus === 'Y')
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Jadwal</button>
                </div>
            @endunless
        </form>
        <div class="mt-4 pt-4 border-t border-outline-variant">
            <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Panel Penguji Tambahan</p>
            <ul class="mb-3 space-y-1">
                @forelse ($ta->panelProposal as $p)
                    <li class="flex items-center justify-between text-body-sm font-body-sm">
                        <span>{{ $p->dosen->Nama ?? $p->DosenID }}</span>
                        @unless ($ta->Lulus === 'Y')
                            <form method="POST" action="{{ route('ta-admin.dosen.destroy', $p) }}" onsubmit="return confirm('Hapus penguji ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-error text-xs">Hapus</button>
                            </form>
                        @endunless
                    </li>
                @empty
                    <li class="text-body-sm font-body-sm text-on-surface-variant">Belum ada panel tambahan.</li>
                @endforelse
            </ul>
            @unless ($ta->Lulus === 'Y')
                <form method="POST" action="{{ route('ta-admin.dosen.store', $ta) }}" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="Tipe" value="2">
                    <div class="flex-1"><x-form.select name="DosenID" label="Tambah Penguji" :options="$dosenOptions" /></div>
                    <button type="submit" class="self-end px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Tambah</button>
                </form>
            @endunless
        </div>
    </div>

    {{-- Seminar Hasil / Ujian --}}
    <div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Seminar Hasil / Ujian Akhir</h3>
        <form method="POST" action="{{ route('ta-admin.ujian.update', ['jenis' => 'hasil', 'ta' => $ta]) }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.select name="Penguji" label="Penguji Utama" :options="$dosenOptions" :selected="$ta->Penguji" :disabled="$ta->Lulus === 'Y'" required />
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="Tanggal" label="Tanggal" type="date" :value="$ta->TglUjian?->format('Y-m-d')" :disabled="$ta->Lulus === 'Y'" required />
                <x-form.input name="Jam" label="Jam" type="time" :value="$ta->JamUjian" :disabled="$ta->Lulus === 'Y'" required />
            </div>
            @unless ($ta->Lulus === 'Y')
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Jadwal</button>
                </div>
            @endunless
        </form>
        <div class="mt-4 pt-4 border-t border-outline-variant">
            <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Panel Penguji Tambahan</p>
            <ul class="mb-3 space-y-1">
                @forelse ($ta->panelHasil as $p)
                    <li class="flex items-center justify-between text-body-sm font-body-sm">
                        <span>{{ $p->dosen->Nama ?? $p->DosenID }}</span>
                        @unless ($ta->Lulus === 'Y')
                            <form method="POST" action="{{ route('ta-admin.dosen.destroy', $p) }}" onsubmit="return confirm('Hapus penguji ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-error text-xs">Hapus</button>
                            </form>
                        @endunless
                    </li>
                @empty
                    <li class="text-body-sm font-body-sm text-on-surface-variant">Belum ada panel tambahan.</li>
                @endforelse
            </ul>
            @unless ($ta->Lulus === 'Y')
                <form method="POST" action="{{ route('ta-admin.dosen.store', $ta) }}" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="Tipe" value="1">
                    <div class="flex-1"><x-form.select name="DosenID" label="Tambah Penguji" :options="$dosenOptions" /></div>
                    <button type="submit" class="self-end px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-label-sm text-label-sm hover:bg-surface-container transition-colors">Tambah</button>
                </form>
            @endunless
        </div>
    </div>
</div>

{{-- Bimbingan log --}}
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden mb-gutter">
    <div class="p-card-padding border-b border-outline-variant bg-surface-container-lowest">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Bimbingan ({{ $ta->bimbingan->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pembimbing</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($ta->bimbingan as $b)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->TglBimbingan->translatedFormat('d M Y') }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $b->Tipe == 1 ? 'Pembimbing 1' : 'Pembimbing 2' }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm">{{ $b->Catatan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat bimbingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Grading --}}
@unless ($ta->Lulus === 'Y')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Penilaian Akhir</h3>
    <form method="POST" action="{{ route('ta-admin.lulus', $ta) }}" class="space-y-4">
        @csrf @method('PUT')
        <x-form.select name="StatusLulusID" label="Status Kelulusan" :options="$statusLulus->pluck('Nama', 'StatusLulusID')" required />
        <x-form.select name="NilaiID" label="Nilai" :options="$nilai->mapWithKeys(fn ($n) => [$n->NilaiID => $n->Nama . ' (Bobot ' . $n->Bobot . ')'])" required />
        <x-form.textarea name="Keterangan" label="Keterangan" :value="$ta->Keterangan" />
        <p class="font-body-sm text-body-sm text-on-surface-variant">Menyimpan penilaian akan mengunci data TA ini dari perubahan lebih lanjut dan memperbarui nilai matakuliah Tugas Akhir pada transkrip mahasiswa.</p>
        <div class="flex justify-end gap-3 pt-2">
            <button type="submit" onclick="return confirm('Simpan nilai akhir? Data tidak dapat diubah setelah ini.');" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Nilai Akhir</button>
        </div>
    </form>
</div>
@endunless

{{-- Yudisium --}}
@if ($ta->Lulus === 'Y')
<div class="bg-white rounded-xl elevation-1 border border-outline-variant p-card-padding max-w-xl">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">SK Yudisium</h3>
    @if (filled($ta->SKYudisium))
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">No. SK Yudisium</dt><dd class="font-body-md text-body-md">{{ $ta->SKYudisium }}</dd></div>
            <div><dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal SK</dt><dd class="font-body-md text-body-md">{{ optional($ta->TglSKYudisium)->translatedFormat('d M Y') }}</dd></div>
        </dl>
        <p class="mt-3 font-body-sm text-body-sm text-on-surface-variant">Mahasiswa telah diyudisium — status akademik telah diperbarui menjadi Lulus.</p>
    @else
        <form method="POST" action="{{ route('ta-admin.yudisium', $ta) }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.input name="SKYudisium" label="No. SK Yudisium" required />
            <x-form.input name="TglSKYudisium" label="Tanggal SK" type="date" :value="now()->toDateString()" required />
            <p class="font-body-sm text-body-sm text-on-surface-variant">Menerbitkan SK Yudisium akan mengubah status akademik mahasiswa menjadi Lulus, sehingga dapat mendaftar wisuda.</p>
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Terbitkan SK Yudisium</button>
            </div>
        </form>
    @endif
</div>
@endif
@endsection
