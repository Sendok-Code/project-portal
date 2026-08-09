@php
    $mhsw = $wisudawan->mahasiswa;
    $prodi = $mhsw->prodi ?? null;
@endphp
<x-print-layout title="SKPI" :autoprint="false">
    <div class="letterhead" style="position:relative;">
        <div style="position:absolute; left:0; top:0;">{!! $qr !!}</div>
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $identitas->Nama ?? 'Universitas Bung Hatta' }}</h1>
    </div>

    <p class="doc-title">SURAT KETERANGAN PENDAMPING IJAZAH<br><span style="font-size:10pt; text-decoration:none;">(DIPLOMA SUPPLEMENT)</span></p>
    <p class="nomor">Nomor: {{ $wisudawan->NomorSKPI ?: '.....................................' }}</p>

    <table class="info">
        <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
        <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
        <tr><td>Program Studi / Study Program</td><td>: {{ $skpiProdi->Nama ?? ($prodi->Nama ?? '-') }} / {{ $skpiProdi->Nama_en ?? '-' }}</td></tr>
        <tr><td>Gelar / Degree</td><td>: {{ $skpiProdi->GelarLengkap ?? ($prodi->GelarLengkap ?? '-') }} ({{ $skpiProdi->Gelar ?? ($prodi->Gelar ?? '-') }})</td></tr>
        <tr><td>Bahasa Pengantar / Language of Instruction</td><td>: {{ $skpiProdi->BahasaPengantar ?: 'Bahasa Indonesia' }} / {{ $skpiProdi->BahasaPengantar_en ?: 'Indonesian' }}</td></tr>
        <tr><td>Lama Studi / Duration</td><td>: {{ $skpiProdi->LamaStudi ?: '-' }}</td></tr>
    </table>

    <p class="justify" style="margin-top:16px;">{{ $skpiPt->PembukaSKPI ?: 'Surat keterangan ini menjelaskan kualifikasi dan capaian pembelajaran lulusan.' }}</p>
    <p class="justify" style="font-style:italic; color:#444;">{{ $skpiPt->PembukaSKPI_en ?: 'This document describes the qualifications and learning outcomes achieved by the graduate.' }}</p>

    <table class="info" style="width:100%; margin-top:12px;">
        <tr><td style="width:35%; vertical-align:top;"><b>Kemampuan Kerja / Work Capability</b></td><td>{{ $skpiProdi->KemampuanKerja ?: '-' }}<br><i style="color:#444;">{{ $skpiProdi->KemampuanKerja_en ?: '-' }}</i></td></tr>
        <tr><td style="vertical-align:top;"><b>Penguasaan Pengetahuan / Knowledge</b></td><td>{{ $skpiProdi->PenguasaanPengetahuan ?: '-' }}<br><i style="color:#444;">{{ $skpiProdi->PenguasaanPengetahuan_en ?: '-' }}</i></td></tr>
        <tr><td style="vertical-align:top;"><b>Sikap Khusus / Special Attitude</b></td><td>{{ $skpiProdi->SikapKhusus ?: '-' }}<br><i style="color:#444;">{{ $skpiProdi->SikapKhusus_en ?: '-' }}</i></td></tr>
    </table>

    @if ($prestasi->isNotEmpty())
        <p style="margin-top:16px;"><b>Prestasi &amp; Kegiatan Ekstrakurikuler / Achievements &amp; Extracurricular Activities</b></p>
        <table style="width:100%; border-collapse:collapse;" border="1" cellpadding="5">
            <thead><tr><th>Kegiatan</th><th>Tempat</th></tr></thead>
            <tbody>
                @foreach ($prestasi as $p)
                    <tr><td>{{ $p->SKPI_Kegiatan ?: '-' }}</td><td>{{ $p->SKPI_Tempat ?: '-' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="signature-row">
        <div class="signature-block"></div>
        <div class="signature-block">
            <p>Padang, {{ now()->translatedFormat('d F Y') }}<br><b>Rektor</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $identitas->Pejabat ?: '.....................................' }}</b></p>
        </div>
    </div>
</x-print-layout>
