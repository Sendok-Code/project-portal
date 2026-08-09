@php
    $mhsw = $kompre->mahasiswa;
    $prodi = $mhsw->prodi ?? null;
    $fakultas = $prodi->fakultas ?? null;
@endphp
<x-print-layout title="SK Penunjukan Tim Penguji Komprehensif">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
        <p>{{ $fakultas->Alamat ?? '' }} {{ $fakultas->Kota ?? '' }} · Telp. {{ $fakultas->Telepon ?? '-' }} · {{ $fakultas->Email ?? '' }}</p>
    </div>

    <p class="doc-title">KEPUTUSAN DEKAN {{ $fakultas->Nama ?? '' }}</p>
    <p class="nomor">Nomor: {{ $kompre->NoSK ?: '.....................................' }}</p>
    <p class="doc-subtitle" style="font-weight:bold;">TENTANG</p>
    <p class="doc-title" style="text-decoration:none;">PENUNJUKAN TIM PENGUJI UJIAN KOMPREHENSIF</p>
    <p class="doc-subtitle">DEKAN {{ strtoupper($fakultas->Nama ?? '') }},</p>

    <p class="justify"><b>Menimbang</b> :</p>
    <ol class="legal">
        <li>bahwa mahasiswa Program Studi {{ $prodi->Nama ?? '-' }} yang tersebut namanya di bawah ini akan mengikuti Ujian Komprehensif sebagai salah satu syarat penyelesaian studi;</li>
        <li>bahwa untuk kelancaran pelaksanaan ujian dimaksud, perlu ditunjuk tim penguji;</li>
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
        <p><b>Pertama</b> : Menunjuk Tim Penguji Ujian Komprehensif bagi mahasiswa:</p>
        <table class="info" style="margin-left:20px;">
            <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
            <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
            <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
            <tr><td>Tanggal Ujian</td><td>: {{ $kompre->TanggalUjian?->translatedFormat('d F Y') }}</td></tr>
        </table>
        <p><b>Kedua</b> : Susunan Tim Penguji sebagai berikut:</p>
        <table class="info" style="margin-left:20px;">
            @forelse ($kompre->komponen as $i => $k)
                <tr><td>{{ $i === 0 ? 'Ketua' : 'Anggota '.$i }} ({{ $k->mataUji->Nama ?? '-' }})</td><td>: {{ $k->dosenPenguji->Nama ?? '-' }}</td></tr>
            @empty
                <tr><td>Koordinator</td><td>: {{ $kompre->dosenKoordinator->Nama ?? '-' }}</td></tr>
            @endforelse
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
