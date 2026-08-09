@extends('layouts.admin')

@section('title', 'Biodata - SIAKAD Mahasiswa')

@php
    $portalName = 'SIAKAD Mahasiswa';
    $userName = $mhsw->Nama ?? $mhsw->MhswID;
    $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
    $logoutRoute = route('mahasiswa.logout');

    $agamaOptions = $agama->pluck('Nama', 'Agama');
    $pendidikanOptions = $pendidikanOrtu->pluck('Nama', 'Pendidikan');
    $hidupOptions = $hidup->pluck('Nama', 'Hidup');
@endphp

@section('page-title', 'Biodata')
@section('page-subtitle', 'Data ini diisi saat PMB — perbarui di sini jika ada yang perlu dikoreksi')

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Biodata Diri</h3>
    <form method="POST" action="{{ route('biodata.update') }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-form.select name="Kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="$mhsw->Kelamin" />
            <x-form.input name="TempatLahir" label="Tempat Lahir" :value="$mhsw->TempatLahir" />
            <x-form.input name="TanggalLahir" label="Tanggal Lahir" type="date" :value="optional($mhsw->TanggalLahir)->format('Y-m-d')" />
        </div>
        <x-form.select name="Agama" label="Agama" :options="$agamaOptions" :selected="$mhsw->Agama" />
        <x-form.textarea name="Alamat" label="Alamat" :value="$mhsw->Alamat" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="biodata-propinsi" class="block font-label-md text-label-md text-on-surface mb-1.5">Propinsi</label>
                <select name="PropinsiID" id="biodata-propinsi" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm bg-white">
                    <option value="">Pilih...</option>
                    @foreach ($propinsiOptions as $p)
                        <option value="{{ $p->PropinsiID }}" @selected($biodataPropinsiId === $p->PropinsiID)>{{ $p->NamaPropinsi }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="biodata-daerah" class="block font-label-md text-label-md text-on-surface mb-1.5">Kabupaten/Kota</label>
                <select name="DaerahID" id="biodata-daerah" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm bg-white">
                    <option value="">Pilih...</option>
                    @foreach ($biodataKabupatenOptions as $opt)
                        <option value="{{ $opt['value'] }}" @selected($biodataDaerahId === $opt['value'])>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <x-form.input name="Telepon" label="Telepon" :value="$mhsw->Telepon" />
            <x-form.input name="Handphone" label="Handphone" :value="$mhsw->Handphone" />
            <x-form.input name="Email" label="Email" type="email" :value="$mhsw->Email" />
            <x-form.input name="Whatsapp" label="Whatsapp" :value="$mhsw->Whatsapp" />
            <x-form.input name="Instagram" label="Instagram" :value="$mhsw->Instagram" />
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Biodata</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant">
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Data Orang Tua</h3>
    <form method="POST" action="{{ route('biodata.ortu.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wide">Ayah</p>
                <x-form.input name="NamaAyah" label="Nama Ayah" :value="$mhsw->NamaAyah" />
                <x-form.input name="NIKAyah" label="NIK Ayah" :value="$mhsw->NIKAyah" />
                <x-form.select name="AgamaAyah" label="Agama" :options="$agamaOptions" :selected="$mhsw->AgamaAyah" />
                <x-form.select name="PendidikanAyah" label="Pendidikan" :options="$pendidikanOptions" :selected="$mhsw->PendidikanAyah" />
                <x-form.input name="PekerjaanAyah" label="Pekerjaan" :value="$mhsw->PekerjaanAyah" />
                <x-form.input name="InstansiAyah" label="Instansi" :value="$mhsw->InstansiAyah" />
                <x-form.input name="PangkatGolAyah" label="Pangkat/Golongan" :value="$mhsw->PangkatGolAyah" />
                <x-form.input name="NIPAyah" label="NIP" :value="$mhsw->NIPAyah" />
                <x-form.input name="PenghasilanAyah" label="Penghasilan/Bulan (Rp)" :value="$mhsw->PenghasilanAyah" />
                <x-form.select name="HidupAyah" label="Status" :options="$hidupOptions" :selected="$mhsw->HidupAyah" />
            </div>
            <div class="space-y-4">
                <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wide">Ibu</p>
                <x-form.input name="NamaIbu" label="Nama Ibu" :value="$mhsw->NamaIbu" />
                <x-form.input name="NIKIbu" label="NIK Ibu" :value="$mhsw->NIKIbu" />
                <x-form.select name="AgamaIbu" label="Agama" :options="$agamaOptions" :selected="$mhsw->AgamaIbu" />
                <x-form.select name="PendidikanIbu" label="Pendidikan" :options="$pendidikanOptions" :selected="$mhsw->PendidikanIbu" />
                <x-form.input name="PekerjaanIbu" label="Pekerjaan" :value="$mhsw->PekerjaanIbu" />
                <x-form.input name="InstansiIbu" label="Instansi" :value="$mhsw->InstansiIbu" />
                <x-form.input name="PangkatGolIbu" label="Pangkat/Golongan" :value="$mhsw->PangkatGolIbu" />
                <x-form.input name="NIPIbu" label="NIP" :value="$mhsw->NIPIbu" />
                <x-form.input name="PenghasilanIbu" label="Penghasilan/Bulan (Rp)" :value="$mhsw->PenghasilanIbu" />
                <x-form.select name="HidupIbu" label="Status" :options="$hidupOptions" :selected="$mhsw->HidupIbu" />
            </div>
        </div>

        <div>
            <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wide mb-4">Alamat Orang Tua</p>
            <x-form.textarea name="AlamatOrtu" label="Alamat" :value="$mhsw->AlamatOrtu" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <x-form.input name="RTOrtu" label="RT" :value="$mhsw->RTOrtu" />
                <x-form.input name="RWOrtu" label="RW" :value="$mhsw->RWOrtu" />
                <x-form.input name="KodePosOrtu" label="Kode Pos" :value="$mhsw->KodePosOrtu" />
                <div>
                    <label for="ortu-propinsi" class="block font-label-md text-label-md text-on-surface mb-1.5">Propinsi</label>
                    <select name="PropinsiOrtuID" id="ortu-propinsi" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm bg-white">
                        <option value="">Pilih...</option>
                        @foreach ($propinsiOptions as $p)
                            <option value="{{ $p->PropinsiID }}" @selected($ortuPropinsiId === $p->PropinsiID)>{{ $p->NamaPropinsi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="ortu-daerah" class="block font-label-md text-label-md text-on-surface mb-1.5">Kabupaten/Kota</label>
                    <select name="DaerahOrtuID" id="ortu-daerah" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm bg-white">
                        <option value="">Pilih...</option>
                        @foreach ($ortuKabupatenOptions as $opt)
                            <option value="{{ $opt['value'] }}" @selected($ortuDaerahId === $opt['value'])>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <x-form.input name="NegaraOrtu" label="Negara" :value="$mhsw->NegaraOrtu" />
                <x-form.input name="TeleponOrtu" label="Telepon" :value="$mhsw->TeleponOrtu" />
                <x-form.input name="HandphoneOrtu" label="Handphone" :value="$mhsw->HandphoneOrtu" />
                <x-form.input name="EmailOrtu" label="Email" type="email" :value="$mhsw->EmailOrtu" />
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Data Orang Tua</button>
        </div>
    </form>
</div>

<script>
    function wireCascadingWilayah(propinsiSelId, daerahSelId) {
        const propinsiSel = document.getElementById(propinsiSelId);
        const daerahSel = document.getElementById(daerahSelId);

        propinsiSel.addEventListener('change', function () {
            daerahSel.innerHTML = '<option value="">Pilih...</option>';
            if (!this.value) return;

            fetch('{{ url('/propinsi') }}/' + this.value + '/kabupaten')
                .then((res) => res.json())
                .then((options) => {
                    options.forEach((opt) => {
                        const option = document.createElement('option');
                        option.value = opt.value;
                        option.textContent = opt.label;
                        daerahSel.appendChild(option);
                    });
                });
        });
    }

    wireCascadingWilayah('biodata-propinsi', 'biodata-daerah');
    wireCascadingWilayah('ortu-propinsi', 'ortu-daerah');
</script>
@endsection
