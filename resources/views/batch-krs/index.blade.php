@extends('layouts.admin')

@section('title', 'Batch KRS - SIAKAD Admin')

@section('page-title', 'Batch KRS')
@section('page-subtitle', 'Registrasi KRS massal untuk satu kelas/kohort sekaligus, berdasarkan paket mata kuliah')

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter max-w-3xl">
    <form method="GET" action="{{ route('batch-krs.index') }}" class="flex flex-wrap gap-3 items-end mb-4">
        <div class="w-72">
            <x-form.select name="KelasID" label="Kelas/Kohort" :options="$kelasList->mapWithKeys(fn($k) => [$k->KelasID => $k->Nama.' — '.($k->prodi->Nama ?? '-').' / '.($k->program->Nama ?? '-').' ('.$k->TahunID.')'])" :selected="$kelas?->KelasID" required />
        </div>
        <button type="submit" class="px-5 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Pilih</button>
    </form>

    @if ($kelas)
        <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 p-4 font-body-sm text-body-sm">
            {{ $jumlahMahasiswa }} mahasiswa aktif terdaftar di kelas <b>{{ $kelas->Nama }}</b>.
        </div>

        @if ($paketList->isEmpty())
            <div class="rounded-lg border border-red-200 bg-red-50 text-red-700 p-4 font-body-sm text-body-sm">
                Belum ada paket mata kuliah (MK Paket) untuk program studi ini.
            </div>
        @else
            <form method="POST" action="{{ route('batch-krs.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="KelasID" value="{{ $kelas->KelasID }}">
                <x-form.select name="MKPaketID" label="Paket Mata Kuliah" :options="$paketList->mapWithKeys(fn($p) => [$p->MKPaketID => $p->Nama.' ('.$p->isi->count().' MK)'])" :selected="old('MKPaketID')" required />
                <x-form.input name="TahunID" label="Tahun Ajaran (Semester Berjalan)" :value="old('TahunID', $kelas->TahunID)" required />
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="HapusKRSLama" value="1" class="rounded border-outline-variant">
                    <span class="font-body-sm text-body-sm">Hapus KRS lama (belum final) sebelum registrasi ulang</span>
                </label>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all" onclick="return confirm('Proses batch KRS untuk seluruh mahasiswa di kelas ini?');">Proses Batch KRS</button>
                </div>
            </form>
        @endif
    @endif
</div>
@endsection
