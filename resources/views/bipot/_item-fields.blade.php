@php($v = fn ($field, $default = null) => old($field, $item?->{$field} ?? $default))
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <x-form.select name="BIPOTNamaID" label="Kategori Biaya" :options="$bipotNama->pluck('Nama', 'BIPOTNamaID')" :selected="$v('BIPOTNamaID')" required />
    <x-form.input name="TambahanNama" label="Keterangan Tambahan" :value="$v('TambahanNama')" />
    <x-form.select name="TrxID" label="Jenis" :options="[1 => 'Tagihan (Charge)', -1 => 'Potongan (Diskon)']" :selected="$v('TrxID', 1)" required />
    <x-form.input name="Jumlah" label="Jumlah (Rp)" type="number" :value="$v('Jumlah', 0)" required />
    <x-form.input name="Prioritas" label="Prioritas Urutan" type="number" :value="$v('Prioritas', 0)" />
    <x-form.select name="Otomatis" label="Ikut Generate Otomatis" :options="['Y' => 'Ya', 'N' => 'Tidak']" :selected="$v('Otomatis', 'Y')" required />
    <x-form.input name="KaliSesi" label="Batas Kali (0=tanpa batas)" type="number" :value="$v('KaliSesi', 0)" />
    <x-form.input name="MulaiSesi" label="Mulai Sesi Ke-" type="number" :value="$v('MulaiSesi', 0)" />
    <x-form.select name="StatusMhswID" label="Filter Status Mahasiswa" :options="$statusMhsw->pluck('Nama', 'StatusMhswID')" :selected="$v('StatusMhswID')" placeholder="Semua Status" />
    <x-form.select name="StatusAwalID" label="Filter Status Awal (Jalur Masuk)" :options="$statusAwal->pluck('Nama', 'StatusAwalID')" :selected="$v('StatusAwalID')" placeholder="Semua Jalur" />
    <x-form.select name="GunakanGradeIPK" label="Filter Berdasarkan IPK" :options="['N' => 'Tidak', 'Y' => 'Ya']" :selected="$v('GunakanGradeIPK', 'N')" required />
    <x-form.select name="GradeIPK" label="Kategori IPK" :options="$gradeIPK->pluck('GradeIPK', 'GradeIPK')" :selected="$v('GradeIPK')" placeholder="-" />
</div>
<div>
    <span class="block font-label-md text-label-md text-on-surface mb-1.5">Dasar Perhitungan</span>
    <div class="flex flex-wrap gap-x-5 gap-y-2">
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PerSKS" value="N">
            <input type="checkbox" name="PerSKS" value="Y" @checked($v('PerSKS') === 'Y')> Per SKS
        </label>
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PerMataKuliah" value="N">
            <input type="checkbox" name="PerMataKuliah" value="Y" @checked($v('PerMataKuliah') === 'Y')> Per Mata Kuliah
        </label>
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PerSKSPraktek" value="N">
            <input type="checkbox" name="PerSKSPraktek" value="Y" @checked($v('PerSKSPraktek') === 'Y')> Per SKS Praktek
        </label>
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PerLab" value="N">
            <input type="checkbox" name="PerLab" value="Y" @checked($v('PerLab') === 'Y')> Per Lab
        </label>
    </div>
</div>
<div>
    <span class="block font-label-md text-label-md text-on-surface mb-1.5">Berlaku Khusus Untuk</span>
    <div class="flex flex-wrap gap-x-5 gap-y-2">
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="Remedial" value="N">
            <input type="checkbox" name="Remedial" value="Y" @checked($v('Remedial') === 'Y')> Remedial
        </label>
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PraktekKerja" value="N">
            <input type="checkbox" name="PraktekKerja" value="Y" @checked($v('PraktekKerja') === 'Y')> Praktek Kerja
        </label>
        <label class="inline-flex items-center gap-2 font-body-sm text-body-sm">
            <input type="hidden" name="PerSkripsi" value="N">
            <input type="checkbox" name="PerSkripsi" value="Y" @checked($v('PerSkripsi') === 'Y')> Skripsi/TA
        </label>
    </div>
</div>
