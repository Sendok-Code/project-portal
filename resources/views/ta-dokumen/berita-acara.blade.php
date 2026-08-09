@php
    $mhsw = $ta->mahasiswa;
    $prodi = $mhsw->prodi;
    $fakultas = $prodi->fakultas ?? null;
    $anggota = $jenis === 'proposal'
        ? collect([$ta->dosenPengujiProposal])->merge($ta->panelProposal->pluck('dosen'))
        : collect([$ta->dosenPenguji])->merge($ta->panelHasil->pluck('dosen'));
    $anggota = $anggota->filter();
@endphp
<x-print-layout :title="$judul" :autoprint="false">
    <div class="letterhead">
        <p class="yayasan">{{ $identitas->Yayasan ?? 'YAYASAN PENDIDIKAN' }}</p>
        <h1>{{ $fakultas->NamaLengkap ?? $fakultas->Nama ?? '-' }}</h1>
        <p>Program Studi {{ $prodi->Nama ?? '-' }}</p>
    </div>

    <p class="doc-title">{{ $judul }}</p>

    <p class="justify" style="margin-top:20px;">
        Pada hari ini, .................................... tanggal .......... bulan .................... tahun ..............,
        bertempat di .........................................................., telah dilaksanakan
        {{ $jenis === 'proposal' ? 'Seminar Proposal' : 'Seminar Hasil/Ujian' }} Tugas Akhir/Skripsi atas nama mahasiswa berikut:
    </p>

    <table class="info" style="margin: 12px 0 20px;">
        <tr><td>Nama</td><td>: {{ $mhsw->Nama }}</td></tr>
        <tr><td>NIM</td><td>: {{ $mhsw->MhswID }}</td></tr>
        <tr><td>Program Studi</td><td>: {{ $prodi->Nama ?? '-' }}</td></tr>
        <tr><td>Judul</td><td>: {{ $ta->Judul }}</td></tr>
    </table>

    <p><b>Tim Penguji dan Nilai:</b></p>
    <table class="info" style="width:100%; border-collapse:collapse;" border="1" cellpadding="6">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penguji</th>
                <th>Jabatan</th>
                <th>Nilai</th>
                <th>Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align:center;">1</td>
                <td>{{ $ta->dosenPembimbing->Nama ?? '-' }}</td>
                <td>Ketua</td>
                <td></td>
                <td></td>
            </tr>
            @if ($ta->dosenPembimbing2)
                <tr>
                    <td style="text-align:center;">2</td>
                    <td>{{ $ta->dosenPembimbing2->Nama }}</td>
                    <td>Sekretaris</td>
                    <td></td>
                    <td></td>
                </tr>
            @endif
            @foreach ($anggota as $i => $dosen)
                <tr>
                    <td style="text-align:center;">{{ $loop->iteration + 2 }}</td>
                    <td>{{ $dosen->Nama }}</td>
                    <td>Anggota</td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="justify" style="margin-top:20px;">
        Berdasarkan hasil {{ $jenis === 'proposal' ? 'seminar proposal' : 'seminar hasil/ujian' }} tersebut, mahasiswa dinyatakan:
        &nbsp;&nbsp;<b>LULUS &nbsp;/&nbsp; TIDAK LULUS &nbsp;/&nbsp; LULUS DENGAN PERBAIKAN</b> *)
    </p>
    <p class="justify">Catatan/Perbaikan: ...........................................................................................................................</p>
    <p class="justify">...........................................................................................................................</p>

    <div class="signature-row">
        <div class="signature-block">
            <p>Mengetahui,<br><b>Dekan {{ $fakultas->Nama ?? '' }}</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $fakultas->Pejabat ?? '.....................................' }}</b></p>
        </div>
        <div class="signature-block">
            <p>Padang, {{ now()->translatedFormat('d F Y') }}<br><b>Ketua Program Studi {{ $prodi->Nama ?? '-' }}</b></p>
            <div class="signature-space"></div>
            <p><b>{{ $prodi->Pejabat ?? '.....................................' }}</b></p>
        </div>
    </div>

    <p style="margin-top:16px; font-size:9pt;">*) coret yang tidak perlu</p>
</x-print-layout>
