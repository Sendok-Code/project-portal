@php
    $mhsw = $wisudawan->mahasiswa;
    $prodi = $mhsw->prodi ?? null;
    $fakultas = $prodi->fakultas ?? null;
    $totalSks = $krs->sum('SKS');
    $totalMutu = $krs->sum(fn($k) => (float) $k->SKS * (float) $k->BobotNilai);
    $ipk = $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0;
@endphp
<x-print-layout title="Transkrip Akademik">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $identitas->Nama ?? 'Universitas Bung Hatta' }}</h1>
        <p>{{ $fakultas->Nama ?? '' }} · Program Studi {{ $prodi->Nama ?? '-' }}</p>
    </div>

    <p class="doc-title">TRANSKRIP AKADEMIK</p>
    <p class="nomor">Nomor: {{ $wisudawan->NomerTranskrip ?: '.....................................' }}</p>

    <table class="info">
        <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
        <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
        <tr><td>Tempat/Tanggal Lahir</td><td>: {{ $mhsw->TempatLahir }}, {{ optional($mhsw->TanggalLahir)->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
        <tr><td>Gelar</td><td>: {{ $prodi->GelarLengkap ?: $prodi->Gelar ?: '-' }}</td></tr>
    </table>

    <table style="width:100%; border-collapse:collapse; margin-top:16px;" border="1" cellpadding="5">
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:12%;">Kode</th>
                <th>Mata Kuliah</th>
                <th style="width:8%;">SKS</th>
                <th style="width:10%;">Nilai</th>
                <th style="width:10%;">Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($krs as $i => $k)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $k->MKKode }}</td>
                    <td>{{ $k->Nama }}</td>
                    <td style="text-align:center;">{{ $k->SKS }}</td>
                    <td style="text-align:center;">{{ $k->GradeNilai }}</td>
                    <td style="text-align:center;">{{ $k->TahunID }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" style="text-align:right;"><b>Total</b></td>
                <td style="text-align:center;"><b>{{ $totalSks }}</b></td>
                <td colspan="2"><b>IPK: {{ number_format($ipk, 2) }}</b></td>
            </tr>
        </tbody>
    </table>

    <div class="signature-row">
        <div class="signature-block"></div>
        <div class="signature-block">
            <p>Padang, {{ now()->translatedFormat('d F Y') }}<br><b>Dekan {{ $fakultas->Nama ?? '' }}</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $fakultas->Pejabat ?: '.....................................' }}</b></p>
        </div>
    </div>
</x-print-layout>
