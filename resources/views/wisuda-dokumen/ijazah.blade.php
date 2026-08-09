@php
    $mhsw = $wisudawan->mahasiswa;
    $prodi = $mhsw->prodi ?? null;
    $fakultas = $prodi->fakultas ?? null;
    $jenjang = $prodi->jenjang ?? null;
    $nomorTampil = $wisudawan->PIN ?: str_replace('T', 'I', $wisudawan->NomerTranskrip ?? '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Ijazah - {{ $mhsw->Nama }}</title>
<style>
    body { font-family: 'Times New Roman', Times, serif; margin: 3cm 2.5cm; color: #1a1a1a; position: relative; }
    .qr { position: absolute; top: 0; left: 0; }
    .header-table td { text-align: left; font-size: 11pt; vertical-align: top; }
    .header-table td.right { text-align: right; }
    .yayasan { text-align: center; font-size: 14pt; margin-top: 30px; letter-spacing: 1px; }
    .script { text-align: center; font-size: 16pt; font-style: italic; margin: 20px 0 4px; }
    .nama { text-align: center; font-size: 26pt; font-weight: bold; margin: 6px 0; }
    .npm { text-align: center; font-size: 11pt; margin-bottom: 20px; }
    .body-text { text-align: justify; font-size: 12pt; line-height: 1.8; margin: 0 20px; }
    .gelar { text-align: center; font-size: 18pt; font-weight: bold; margin: 20px 0; }
    .signature-row { width: 100%; margin-top: 50px; }
    .signature-row td { text-align: center; width: 50%; vertical-align: top; font-size: 11pt; }
    .onlyscreen { text-align: right; margin-bottom: 10px; }
    @media print { .onlyscreen { display: none; } body { margin: 1.5cm 2cm; } }
</style>
</head>
<body>
<div class="onlyscreen"><button onclick="window.print()">Klik Untuk Mencetak</button></div>
<div class="qr">{!! $qr !!}</div>

<table class="header-table" width="100%">
    <tr>
        <td><b>{{ $wisudawan->NomerSeri ? 'No. Seri: '.$wisudawan->NomerSeri : '' }}</b></td>
        <td class="right"><b>{{ $wisudawan->PIN ? 'No. Register/Ijazah Nasional: '.$nomorTampil : 'No. Transkrip: '.($wisudawan->NomerTranskrip ?? '-') }}</b></td>
    </tr>
</table>

<p class="yayasan">{{ strtoupper($identitas->Yayasan ?: 'YAYASAN PENDIDIKAN BUNG HATTA') }}<br>{{ strtoupper($identitas->Nama ?: 'UNIVERSITAS BUNG HATTA') }}</p>

<p class="script">dengan ini menyatakan bahwa :</p>
<p class="nama">{{ $mhsw->Nama }}</p>
<p class="npm">NPM/NIK: {{ $mhsw->MhswID }} / {{ $mhsw->NIK ?: '-' }}</p>

<p class="body-text">
    lahir di {{ $mhsw->TempatLahir ?: '............' }} pada tanggal {{ optional($mhsw->TanggalLahir)->translatedFormat('d F Y') ?: '............' }},
    telah menyelesaikan seluruh kewajiban akademik pada Program Studi {{ $prodi->Nama ?? '-' }}
    {{ $fakultas ? 'Fakultas '.$fakultas->Nama : '' }}, terakreditasi {{ $prodi->Akreditasi ?: '-' }},
    dan berdasarkan hasil yang dicapai, kepadanya diberikan gelar
</p>

<p class="gelar">{{ $prodi->GelarLengkap ?: $prodi->Gelar ?: '-' }} ({{ $prodi->Gelar ?: '-' }})</p>

<p class="body-text" style="text-align:center;">
    pada tanggal {{ optional($wisudawan->wisuda->TglWisuda)->translatedFormat('d F Y') ?: optional($wisudawan->TglSidang)->translatedFormat('d F Y') ?: '............' }}
</p>

<table class="signature-row">
    <tr>
        <td>
            Dekan {{ $fakultas->Nama ?? '' }}<br><br><br><br>
            <b>{{ $fakultas->Pejabat ?: '.....................................' }}</b>
        </td>
        <td>
            Padang, {{ now()->translatedFormat('d F Y') }}<br>
            Rektor<br><br><br>
            <b>{{ $identitas->Pejabat ?: '.....................................' }}</b>
        </td>
    </tr>
</table>

<script>window.print();</script>
</body>
</html>
