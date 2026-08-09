<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Ujian {{ strtoupper($jenis) }} - {{ $mhsw->Nama }} ({{ $mhsw->MhswID }})</title>
    <style>
        body { font-family: Georgia, Tahoma, Verdana, Arial; font-size: 13px; margin: 40px; color: #111; }
        .kartu { border: 2px solid #333; max-width: 500px; margin: 0 auto; padding: 20px; }
        .judul { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 2px; }
        .subjudul { text-align: center; font-size: 12px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 6px; vertical-align: top; font-size: 13px; }
        .no-print { text-align: center; margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="kartu">
        <div class="judul">KARTU PESERTA UJIAN {{ strtoupper($jenis) }}</div>
        <div class="subjudul">{{ $mhsw->prodi->fakultas->Nama ?? '-' }} &mdash; {{ $mhsw->prodi->Nama ?? '-' }}</div>

        <table>
            <tr><td width="35%">NPM</td><td width="2%">:</td><td><b>{{ $mhsw->MhswID }}</b></td></tr>
            <tr><td>Nama</td><td>:</td><td><b>{{ $mhsw->Nama }}</b></td></tr>
            <tr><td>Program Studi</td><td>:</td><td>{{ $mhsw->prodi->Nama ?? '-' }}</td></tr>
        </table>

        <hr>

        <table>
            <tr><td width="35%">Mata Kuliah</td><td width="2%">:</td><td><b>{{ $krs->mataKuliah->Nama ?? $krs->Nama }} ({{ $krs->MKKode }})</b></td></tr>
            <tr><td>Dosen</td><td>:</td><td>{{ $krs->dosen->Nama ?? 'Belum ditentukan' }}</td></tr>
            <tr><td>Hari/Tanggal</td><td>:</td><td><b>{{ $ujian->Tanggal->translatedFormat('l, d F Y') }}</b></td></tr>
            <tr><td>Waktu</td><td>:</td><td><b>{{ $ujian->JamMulai->format('H:i') }} &ndash; {{ $ujian->JamSelesai->format('H:i') }}</b></td></tr>
            <tr><td>Ruang</td><td>:</td><td><b>{{ $ujian->RuangID ?: '-' }}</b></td></tr>
        </table>

        <br>
        <p style="font-size:11px;">Kartu ini wajib dibawa saat mengikuti ujian. Peserta yang tidak membawa kartu ujian dapat dikenakan sanksi sesuai ketentuan yang berlaku.</p>
    </div>
</body>
</html>
