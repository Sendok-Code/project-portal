@php
    $mhsw = $ta->mahasiswa;
    $prodi = $mhsw->prodi;
    $fakultas = $prodi->fakultas ?? null;
@endphp
<x-print-layout title="Surat Pengantar Penelitian" :autoprint="false">
    <div class="onlyscreen" style="text-align:left; border:1px solid #ccc; padding:16px; margin-bottom:20px; font-family:sans-serif;">
        <form method="POST" action="{{ route('ta-dokumen.surat-pengantar.update', $ta) }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:end;">
            @csrf
            @method('PUT')
            <div>
                <label style="display:block; font-size:11px;">Instansi Tujuan</label>
                <input type="text" name="Instansi" value="{{ old('Instansi', $surat->Instansi ?? '') }}" required style="padding:6px;">
            </div>
            <div>
                <label style="display:block; font-size:11px;">Tujuan (Jabatan)</label>
                <input type="text" name="Tujuan" value="{{ old('Tujuan', $surat->Tujuan ?? '') }}" required style="padding:6px;">
            </div>
            <div>
                <label style="display:block; font-size:11px;">cq</label>
                <input type="text" name="cq" value="{{ old('cq', $surat->cq ?? '') }}" style="padding:6px;">
            </div>
            <div>
                <label style="display:block; font-size:11px;">Kota</label>
                <input type="text" name="Kota" value="{{ old('Kota', $surat->Kota ?? '') }}" required style="padding:6px;">
            </div>
            <button type="submit" style="padding:8px 16px;">Simpan</button>
            @if ($surat)
                <button type="button" onclick="window.print()" style="padding:8px 16px;">Cetak</button>
            @endif
        </form>
    </div>

    @if ($surat)
        <div class="letterhead">
            <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
            <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
            <p>{{ $fakultas->Alamat ?? '' }} {{ $fakultas->Kota ?? '' }} · Telp. {{ $fakultas->Telepon ?? '-' }} · {{ $fakultas->Email ?? '' }}</p>
        </div>

        <table style="width:100%;">
            <tr>
                <td class="nomor" style="text-align:left;">Nomor: .....................................<br>Lampiran: -<br>Perihal: Permohonan Izin/Rekomendasi Penelitian</td>
                <td style="text-align:right; vertical-align:top;">{{ $surat->Kota }}, {{ now()->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <p style="margin-top:20px;">Kepada Yth,<br>{{ $surat->Tujuan }}<br>@if($surat->cq) c.q. {{ $surat->cq }}<br>@endif di {{ $surat->Instansi }}</p>

        <p class="justify" style="margin-top:20px;">Dengan hormat,</p>
        <p class="justify">
            Dalam rangka penyusunan tugas akhir/skripsi, kami mohon kiranya Bapak/Ibu dapat memberikan izin/rekomendasi
            penelitian kepada mahasiswa kami berikut:
        </p>
        <table class="info" style="margin: 12px 0 20px;">
            <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
            <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
            <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
            <tr><td>Alamat</td><td>: {{ $mhsw->Alamat ?? '-' }}</td></tr>
            <tr><td>No. Telepon/Email</td><td>: {{ $mhsw->Handphone ?? $mhsw->Telepon ?? '-' }} / {{ $mhsw->Email ?? '-' }}</td></tr>
            <tr><td>Judul Penelitian</td><td>: {{ $ta->Judul }}</td></tr>
            <tr><td>Dosen Pembimbing</td><td>: {{ $ta->dosenPembimbing->Nama ?? '-' }}@if($ta->dosenPembimbing2) , {{ $ta->dosenPembimbing2->Nama }}@endif</td></tr>
        </table>
        <p class="justify">Demikian surat ini kami sampaikan, atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>

        <div class="signature-row">
            <div class="signature-block"></div>
            <div class="signature-block">
                <p><b>Ketua Program Studi {{ $prodi->Nama ?? '-' }}</b></p>
                <div class="signature-space"></div>
                <p><b>{{ $prodi->Pejabat ?? '.....................................' }}</b></p>
            </div>
        </div>
    @else
        <p class="onlyscreen" style="font-family:sans-serif;">Isi data instansi tujuan di atas terlebih dahulu, lalu klik Simpan untuk membuat surat.</p>
    @endif
</x-print-layout>
