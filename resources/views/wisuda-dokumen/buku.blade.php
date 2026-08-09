<x-print-layout :title="'Buku Wisuda - '.$wisuda->Nama" :autoprint="false">
    <p class="doc-title">DAFTAR WISUDAWAN</p>
    <p class="doc-subtitle">{{ $wisuda->Nama }}</p>

    <table style="width:100%; border-collapse:collapse; margin-top:16px;" border="1" cellpadding="5">
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:14%;">NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th style="width:10%;">IPK</th>
                <th style="width:14%;">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($wisudawan as $i => $w)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $w->MhswID }}</td>
                    <td>{{ $w->mahasiswa->Nama ?? '-' }}</td>
                    <td>{{ $w->mahasiswa->prodi->Nama ?? '-' }} ({{ $w->mahasiswa->prodi->jenjang->Nama ?? '-' }})</td>
                    <td style="text-align:center;">{{ number_format((float) $w->IPK, 2) }}</td>
                    <td style="text-align:center;">{{ $w->Predikat ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; padding:16px;">Belum ada wisudawan tervalidasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top:16px;">Total: {{ $wisudawan->count() }} wisudawan</p>
</x-print-layout>
