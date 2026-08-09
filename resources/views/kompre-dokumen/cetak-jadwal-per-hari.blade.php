<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10pt; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
    .header h1 { font-size: 13pt; margin: 2px 0; }
    .header p { font-size: 9pt; margin: 1px 0; }
    .doc-title { text-align: center; font-weight: bold; text-decoration: underline; margin: 10px 0 16px; }
    table.jadwal { width: 100%; border-collapse: collapse; }
    table.jadwal th, table.jadwal td { border: 1px solid #000; padding: 5px 8px; font-size: 9pt; }
    table.jadwal th { background: #eee; text-align: center; }
    .signature-row { width: 100%; margin-top: 30px; }
    .signature-row td { text-align: center; width: 50%; padding-top: 40px; vertical-align: bottom; }
</style>
</head>
<body>
    <div class="header">
        <p>{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $identitas->Nama ?? 'Universitas Bung Hatta' }}</h1>
        <p>{{ $identitas->Alamat1 ?? '' }} {{ $identitas->Kota ?? '' }}</p>
    </div>

    <p class="doc-title">JADWAL UJIAN KOMPREHENSIF TANGGAL {{ strtoupper($tanggal->translatedFormat('l, d F Y')) }}</p>

    <table class="jadwal">
        <thead>
            <tr>
                <th style="width:4%;">No</th>
                <th style="width:12%;">NIM</th>
                <th style="width:18%;">Mahasiswa</th>
                <th style="width:14%;">Prodi</th>
                <th style="width:16%;">Penguji</th>
                <th style="width:10%;">Waktu</th>
                <th style="width:10%;">Ruang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kompre as $i => $k)
                @forelse ($k->komponen as $j => $komp)
                    <tr>
                        <td style="text-align:center;">{{ $j === 0 ? $i + 1 : '' }}</td>
                        <td>{{ $j === 0 ? $k->MhswID : '' }}</td>
                        <td>{{ $j === 0 ? ($k->mahasiswa->Nama ?? '-') : '' }}</td>
                        <td>{{ $j === 0 ? ($k->mahasiswa->prodi->Nama ?? '-') : '' }}</td>
                        <td>{{ $komp->dosenPenguji->Nama ?? '-' }} ({{ $komp->mataUji->Nama ?? '-' }})</td>
                        <td style="text-align:center;">{{ $j === 0 ? ($k->JamMulai.'-'.$k->JamSelesai) : '' }}</td>
                        <td style="text-align:center;">{{ $j === 0 ? ($k->RuangID ?: '-') : '' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td style="text-align:center;">{{ $i + 1 }}</td>
                        <td>{{ $k->MhswID }}</td>
                        <td>{{ $k->mahasiswa->Nama ?? '-' }}</td>
                        <td>{{ $k->mahasiswa->prodi->Nama ?? '-' }}</td>
                        <td>{{ $k->dosenKoordinator->Nama ?? '-' }} (Koordinator)</td>
                        <td style="text-align:center;">{{ $k->JamMulai }}-{{ $k->JamSelesai }}</td>
                        <td style="text-align:center;">{{ $k->RuangID ?: '-' }}</td>
                    </tr>
                @endforelse
            @empty
                <tr><td colspan="7" style="text-align:center; padding:20px;">Tidak ada ujian komprehensif pada tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature-row">
        <tr>
            <td>Mengetahui,<br>Kepala BAA<br><br><br><br><b>{{ $pejabatKabaa->Nama ?? '.....................................' }}</b></td>
            <td>Padang, {{ now()->translatedFormat('d F Y') }}<br>Ketua Jurusan<br><br><br><br><b>{{ $pejabatKetua->Nama ?? '.....................................' }}</b></td>
        </tr>
    </table>
</body>
</html>
