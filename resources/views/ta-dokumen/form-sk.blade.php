@php
    $mhsw = $ta->mahasiswa;
    $prodi = $mhsw->prodi;
    $fakultas = $prodi->fakultas ?? null;
@endphp
<x-print-layout title="SK Penunjukan Pembimbing">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
        <p>{{ $fakultas->Alamat ?? '' }} {{ $fakultas->Kota ?? '' }} · Telp. {{ $fakultas->Telepon ?? '-' }} · {{ $fakultas->Email ?? '' }}</p>
    </div>

    <p class="doc-title">KEPUTUSAN DEKAN {{ $fakultas->Nama ?? '' }}</p>
    <p class="nomor">Nomor: &nbsp;.....................................</p>
    <p class="doc-subtitle" style="font-weight:bold;">TENTANG</p>
    <p class="doc-title" style="text-decoration:none;">PENUNJUKAN PEMBIMBING PENELITIAN/TUGAS AKHIR</p>
    <p class="doc-subtitle">DEKAN {{ strtoupper($fakultas->Nama ?? '') }},</p>

    <p class="justify"><b>Menimbang</b> :</p>
    <ol class="legal">
        <li>bahwa mahasiswa Program Studi {{ $prodi->Nama ?? '-' }} yang tersebut namanya di bawah ini telah memenuhi syarat untuk menyusun tugas akhir/skripsi;</li>
        <li>bahwa untuk kelancaran penyusunan tugas akhir/skripsi dimaksud, perlu ditunjuk dosen pembimbing;</li>
        <li>bahwa berdasarkan pertimbangan sebagaimana dimaksud pada huruf a dan b, perlu ditetapkan dengan Keputusan Dekan.</li>
    </ol>

    <p class="justify"><b>Mengingat</b> :</p>
    <ol class="legal">
        <li>Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;</li>
        <li>Statuta Universitas Bung Hatta;</li>
        <li>Pedoman Akademik Universitas Bung Hatta yang berlaku.</li>
    </ol>

    <p class="doc-subtitle" style="font-weight:bold; margin-top:16px;">MEMUTUSKAN</p>
    <div class="menetapkan">
        <p><b>Menetapkan</b></p>
        <p><b>Pertama</b> : Menunjuk Dosen Pembimbing Penelitian/Tugas Akhir bagi mahasiswa:</p>
        <table class="info" style="margin-left:20px;">
            <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
            <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
            <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
            <tr><td>Judul</td><td>: {{ $ta->Judul }}</td></tr>
        </table>
        <p><b>Kedua</b> : Dosen Pembimbing sebagai berikut:</p>
        <table class="info" style="margin-left:20px;">
            <tr><td>Pembimbing I</td><td>: {{ $ta->dosenPembimbing->Nama ?? '-' }}</td></tr>
            @if ($ta->dosenPembimbing2)
                <tr><td>Pembimbing II</td><td>: {{ $ta->dosenPembimbing2->Nama }}</td></tr>
            @endif
        </table>
        <p><b>Ketiga</b> : Keputusan ini berlaku sejak tanggal ditetapkan, dengan ketentuan akan diperbaiki sebagaimana mestinya apabila di kemudian hari terdapat kekeliruan.</p>
    </div>

    <div class="signature-row">
        <div class="signature-block"></div>
        <div class="signature-block">
            <p>Ditetapkan di Padang<br>pada tanggal {{ now()->translatedFormat('d F Y') }}</p>
            <p><b>Dekan {{ $fakultas->Nama ?? '' }}</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $fakultas->Pejabat ?? '.....................................' }}</b></p>
        </div>
    </div>
</x-print-layout>
