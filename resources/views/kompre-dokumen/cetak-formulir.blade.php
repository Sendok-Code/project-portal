<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10pt; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
    .header h1 { font-size: 13pt; margin: 2px 0; }
    .doc-title { text-align: center; font-weight: bold; text-decoration: underline; margin: 10px 0 16px; }
    table.info td { padding: 3px 10px 3px 0; }
    table.rubrik { width: 100%; border-collapse: collapse; margin-top: 16px; }
    table.rubrik th, table.rubrik td { border: 1px solid #000; padding: 6px 8px; }
    table.rubrik th { background: #eee; text-align: center; }
    .rating-box { display: inline-block; width: 18px; height: 18px; border: 1px solid #000; margin-right: 4px; }
    table.legenda { width: 60%; border-collapse: collapse; margin-top: 20px; }
    table.legenda th, table.legenda td { border: 1px solid #000; padding: 4px 8px; font-size: 9pt; }
    table.legenda th { background: #eee; }
    .signature-row { width: 100%; margin-top: 40px; }
    .signature-row td { text-align: center; width: 50%; padding-top: 50px; vertical-align: bottom; }
</style>
</head>
<body>
    <div class="header">
        <h1>FORMULIR PENILAIAN UJIAN KOMPREHENSIF</h1>
        <p>Program Studi {{ $prodi->Nama ?? '-' }}</p>
    </div>

    <table class="info">
        <tr><td>Nama Peserta</td><td>: .....................................................</td></tr>
        <tr><td>NIM</td><td>: .....................................................</td></tr>
        <tr><td>Semester/Tahun Akademik</td><td>: .....................................................</td></tr>
        <tr><td>Nama Penguji</td><td>: .....................................................</td></tr>
    </table>

    <table class="rubrik">
        <thead>
            <tr>
                <th style="width:6%;">No</th>
                <th>Kriteria Penilaian</th>
                <th style="width:36%;">Skor (0 - 4)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align:center;">1</td>
                <td>Penguasaan Materi Bidang Ilmu</td>
                <td><span class="rating-box"></span> 0 <span class="rating-box"></span> 1 <span class="rating-box"></span> 2 <span class="rating-box"></span> 3 <span class="rating-box"></span> 4</td>
            </tr>
            <tr>
                <td style="text-align:center;">2</td>
                <td>Kemampuan Analisis dan Argumentasi</td>
                <td><span class="rating-box"></span> 0 <span class="rating-box"></span> 1 <span class="rating-box"></span> 2 <span class="rating-box"></span> 3 <span class="rating-box"></span> 4</td>
            </tr>
            <tr>
                <td style="text-align:center;">3</td>
                <td>Sikap dan Etika Ujian</td>
                <td><span class="rating-box"></span> 0 <span class="rating-box"></span> 1 <span class="rating-box"></span> 2 <span class="rating-box"></span> 3 <span class="rating-box"></span> 4</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:right;"><b>Rata-rata</b></td>
                <td>.....................................</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:right;"><b>Nilai Akhir (Huruf)</b></td>
                <td>.....................................</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:16px;">Catatan:</p>
    <p>.................................................................................................................................</p>
    <p>.................................................................................................................................</p>

    @if ($legenda->isNotEmpty())
        <p style="margin-top:16px;"><b>Skala Nilai (Program Studi {{ $prodi->Nama ?? '-' }}):</b></p>
        <table class="legenda">
            <thead>
                <tr><th>Rentang Nilai</th><th>Huruf</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @foreach ($legenda as $l)
                    <tr>
                        <td>{{ $l->NilaiMin }} - {{ $l->NilaiMax }}</td>
                        <td style="text-align:center;">{{ $l->Nama }}</td>
                        <td>{{ $l->Lulus === 'Y' ? 'Lulus' : 'Tidak Lulus' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="signature-row">
        <tr>
            <td></td>
            <td>Padang, .....................................<br>Penguji<br><br><br><br>(.....................................)</td>
        </tr>
    </table>
</body>
</html>
