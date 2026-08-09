<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KTM - {{ $mhsw->Nama }} ({{ $mhsw->MhswID }})</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; font-size: 13px; margin: 40px; color: #111; }
        .kartu {
            width: 340px; height: 214px; border-radius: 12px; border: 1px solid #ccc;
            padding: 16px; margin: 0 auto; background: linear-gradient(135deg, #0d47a1, #1976d2);
            color: #fff; position: relative;
        }
        .judul { font-size: 14px; font-weight: bold; }
        .subjudul { font-size: 10px; opacity: .85; margin-bottom: 12px; }
        .foto { width: 70px; height: 90px; background: #fff2; border: 1px solid #fff5; float: left; margin-right: 12px; text-align: center; font-size: 10px; line-height: 90px; }
        .bio div { font-size: 12px; margin-bottom: 2px; }
        .nim { font-size: 16px; font-weight: bold; letter-spacing: 1px; margin-top: 8px; }
        .no-print { text-align: center; margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="kartu">
        <div class="judul">{{ $mhsw->prodi->fakultas->Nama ?? 'KARTU TANDA MAHASISWA' }}</div>
        <div class="subjudul">Kartu Tanda Mahasiswa</div>
        <div class="foto">Foto</div>
        <div class="bio">
            <div><b>{{ $mhsw->Nama }}</b></div>
            <div>{{ $mhsw->prodi->Nama ?? '-' }}</div>
            <div>{{ $mhsw->Kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            <div class="nim">{{ $mhsw->MhswID }}</div>
        </div>
        <div style="clear:both"></div>
    </div>

    <p style="text-align:center; font-size:11px; margin-top:20px;">Berlaku selama status mahasiswa aktif. Kartu ini adalah identitas resmi mahasiswa di lingkungan kampus.</p>
</body>
</html>
