@php
    $mhsw = $ta->mahasiswa;
    $prodi = $mhsw->prodi;
    $fakultas = $prodi->fakultas ?? null;
    $anggota = $jenis === 'proposal'
        ? collect([$ta->dosenPengujiProposal])->merge($ta->panelProposal->pluck('dosen'))
        : collect([$ta->dosenPenguji])->merge($ta->panelHasil->pluck('dosen'));
    $anggota = $anggota->filter();
@endphp
<x-print-layout :title="$judulSk">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
        <p>{{ $fakultas->Alamat ?? '' }} {{ $fakultas->Kota ?? '' }} · Telp. {{ $fakultas->Telepon ?? '-' }} · {{ $fakultas->Email ?? '' }}</p>
    </div>

    <p class="doc-title">KEPUTUSAN DEKAN {{ $fakultas->Nama ?? '' }}</p>
    <p class="nomor">Nomor: &nbsp;.....................................</p>
    <p class="doc-subtitle" style="font-weight:bold;">TENTANG</p>
    <p class="doc-title" style="text-decoration:none;">{{ $judulSk }}</p>
    <p class="doc-subtitle">DEKAN {{ strtoupper($fakultas->Nama ?? '') }},</p>

    <p class="justify"><b>Menimbang</b> :</p>
    <ol class="legal">
        <li>bahwa dalam rangka penyelesaian studi mahasiswa Program Studi {{ $prodi->Nama ?? '-' }}, perlu ditunjuk tim penguji {{ $jenis === 'proposal' ? 'seminar proposal' : 'seminar hasil/ujian' }} tugas akhir/skripsi;</li>
        <li>bahwa mahasiswa yang bersangkutan telah memenuhi persyaratan akademik untuk mengikuti {{ $jenis === 'proposal' ? 'seminar proposal' : 'seminar hasil/ujian' }} tugas akhir/skripsi;</li>
        <li>bahwa berdasarkan pertimbangan sebagaimana dimaksud pada huruf a dan b, perlu ditetapkan dengan Keputusan Dekan.</li>
    </ol>

    <p class="justify"><b>Mengingat</b> :</p>
    <ol class="legal">
        <li>Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;</li>
        <li>Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi tentang Standar Nasional Pendidikan Tinggi;</li>
        <li>Statuta Universitas Bung Hatta;</li>
        <li>Pedoman Akademik Universitas Bung Hatta yang berlaku.</li>
    </ol>

    <p class="doc-subtitle" style="font-weight:bold; margin-top:16px;">MEMUTUSKAN</p>
    <div class="menetapkan">
        <p><b>Menetapkan</b></p>
        <p><b>Pertama</b> : Menunjuk Tim Penguji {{ $jenis === 'proposal' ? 'Seminar Proposal' : 'Seminar Hasil/Ujian' }} Tugas Akhir/Skripsi bagi mahasiswa:</p>
        <table class="info" style="margin-left:20px;">
            <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
            <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
            <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
            <tr><td>Judul</td><td>: {{ $ta->Judul }}</td></tr>
        </table>
        <p><b>Kedua</b> : Susunan Tim Penguji sebagai berikut:</p>
        <table class="info" style="margin-left:20px;">
            <tr><td>Ketua</td><td>: {{ $ta->dosenPembimbing->Nama ?? '-' }}</td></tr>
            @if ($ta->dosenPembimbing2)
                <tr><td>Sekretaris</td><td>: {{ $ta->dosenPembimbing2->Nama }}</td></tr>
            @endif
            @foreach ($anggota as $i => $dosen)
                <tr><td>Anggota {{ $i + 1 }}</td><td>: {{ $dosen->Nama }}</td></tr>
            @endforeach
        </table>
        <p><b>Ketiga</b> : Segala biaya yang timbul akibat keputusan ini dibebankan pada anggaran yang sesuai.</p>
        <p><b>Keempat</b> : Keputusan ini berlaku sejak tanggal ditetapkan, dengan ketentuan akan diperbaiki sebagaimana mestinya apabila di kemudian hari terdapat kekeliruan.</p>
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

    <p style="margin-top:30px;">Tembusan:</p>
    <ol class="legal">
        <li>Rektor Universitas Bung Hatta;</li>
        <li>Ketua Program Studi {{ $prodi->Nama ?? '-' }};</li>
        <li>Yang bersangkutan.</li>
    </ol>
</x-print-layout>
