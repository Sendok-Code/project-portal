<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Transkrip Nilai - {{ $mhsw->Nama }} ({{ $mhsw->MhswID }})</title>
    <style>
        body { font-family: Georgia, Tahoma, Verdana, Arial; font-size: 13px; margin: 40px; color: #111; }
        table { border-collapse: collapse; width: 100%; }
        .header-table td { padding: 2px 6px; vertical-align: top; }
        .judul { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        .subjudul { text-align: center; font-size: 13px; margin-bottom: 20px; }
        .mk-table th, .mk-table td { border: 1px solid #333; padding: 4px 6px; font-size: 12px; }
        .mk-table th { background: #eee; text-align: center; }
        .mk-table td.center { text-align: center; }
        .footer-table td { padding: 3px 6px; font-size: 13px; }
        .no-print { margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="judul">Transkrip Nilai Akademik</div>
    <div class="subjudul">{{ $mhsw->prodi->fakultas->Nama ?? '-' }} &mdash; {{ $mhsw->prodi->Nama ?? '-' }}</div>

    <table class="header-table">
        <tr>
            <td width="15%">NPM</td><td width="2%">:</td><td width="33%"><b>{{ $mhsw->MhswID }}</b></td>
            <td width="15%">Jenjang</td><td width="2%">:</td><td width="33%"><b>{{ $mhsw->prodi->jenjang->Nama ?? '-' }}</b></td>
        </tr>
        <tr>
            <td>Nama</td><td>:</td><td><b>{{ $mhsw->Nama }}</b></td>
            <td>Program Studi</td><td>:</td><td><b>{{ $mhsw->prodi->Nama ?? '-' }}</b></td>
        </tr>
        <tr>
            <td>Tempat/Tgl Lahir</td><td>:</td>
            <td><b>{{ $mhsw->TempatLahir }}, {{ optional($mhsw->TanggalLahir)->translatedFormat('d F Y') }}</b></td>
            <td>Penasehat Akademik</td><td>:</td><td><b>{{ $mhsw->penasehatAkademik->Nama ?? 'Belum diset' }}</b></td>
        </tr>
    </table>

    <br>

    <table class="mk-table">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="12%">Kode MK</th>
                <th width="45%">Nama Mata Kuliah</th>
                <th width="8%">SKS</th>
                <th width="8%">Nilai</th>
                <th width="8%">Bobot</th>
                <th width="8%">Mutu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matakuliah as $i => $k)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $k->MKKode }}</td>
                    <td>{{ $k->Nama }}</td>
                    <td class="center">{{ $k->SKS }}</td>
                    <td class="center">{{ $k->GradeNilai }}</td>
                    <td class="center">{{ number_format((float) $k->BobotNilai, 2) }}</td>
                    <td class="center">{{ number_format($k->SKS * $k->BobotNilai, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">Belum ada nilai final.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right"><b>JUMLAH:</b></td>
                <td class="center"><b>{{ $sksTotal }}</b></td>
                <td></td>
                <td></td>
                <td class="center"><b>{{ number_format($mutuTotal, 2) }}</b></td>
            </tr>
        </tfoot>
    </table>

    <br>

    <table class="footer-table">
        <tr><td width="25%">Jumlah SKS Lulus</td><td width="2%">:</td><td>{{ $sksLulus }} SKS</td></tr>
        <tr><td>Jumlah Nilai Mutu (N &times; K)</td><td>:</td><td>{{ number_format($mutuTotal, 2) }}</td></tr>
        <tr><td><b>Indeks Prestasi Kumulatif (IPK)</b></td><td><b>:</b></td><td><b>{{ number_format($ipk, 2) }}</b></td></tr>
        <tr><td><b>Predikat</b></td><td><b>:</b></td><td><b>{{ $predikat }}</b></td></tr>
    </table>

    <br><br>

    <table class="footer-table">
        <tr>
            <td width="55%"></td>
            <td width="45%" style="text-align:center">{{ $mhsw->prodi->fakultas->Kota ?? '' }}, {{ now()->translatedFormat('d F Y') }}<br><br><br><br>{{ $mhsw->prodi->fakultas->Pejabat ?? '' }}</td>
        </tr>
    </table>

</body>
</html>
