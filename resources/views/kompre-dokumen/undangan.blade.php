@php
    $mhsw = $kompre->mahasiswa;
    $prodi = $mhsw->prodi ?? null;
    $fakultas = $prodi->fakultas ?? null;
@endphp
<x-print-layout title="Undangan Ujian Komprehensif" :autoprint="false">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
        <p>{{ $fakultas->Alamat ?? '' }} {{ $fakultas->Kota ?? '' }} · Telp. {{ $fakultas->Telepon ?? '-' }} · {{ $fakultas->Email ?? '' }}</p>
    </div>

    <table style="width:100%;">
        <tr>
            <td class="nomor" style="text-align:left;">Nomor: .....................................<br>Lampiran: -<br>Perihal: Undangan Menguji Ujian Komprehensif</td>
            <td style="text-align:right; vertical-align:top;">Padang, {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <p style="margin-top:20px;">Kepada Yth,<br>Bapak/Ibu Dosen Penguji<br>di Tempat</p>

    <p class="justify" style="margin-top:20px;">Dengan hormat,</p>
    <p class="justify">
        Sehubungan dengan pelaksanaan Ujian Komprehensif mahasiswa Program Studi {{ $prodi->Nama ?? '-' }}, kami mengundang
        Bapak/Ibu untuk hadir sebagai penguji pada:
    </p>
    <table class="info" style="margin: 12px 0 20px;">
        <tr><td>Nama Mahasiswa</td><td>: {{ $mhsw->Nama }}</td></tr>
        <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
        <tr><td>Hari/Tanggal</td><td>: {{ $kompre->TanggalUjian?->translatedFormat('l, d F Y') }}</td></tr>
        <tr><td>Pukul</td><td>: {{ $kompre->JamMulai }} s.d. {{ $kompre->JamSelesai }} WIB</td></tr>
        <tr><td>Tempat</td><td>: {{ $kompre->RuangID ?: '-' }}</td></tr>
    </table>
    <p class="justify">Demikian surat undangan ini kami sampaikan, atas perhatian dan kesediaan Bapak/Ibu, kami ucapkan terima kasih.</p>

    <div class="signature-row">
        <div class="signature-block"></div>
        <div class="signature-block">
            <p><b>Ketua Program Studi {{ $prodi->Nama ?? '-' }}</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $prodi->Pejabat ?? '.....................................' }}</b></p>
        </div>
    </div>
</x-print-layout>
