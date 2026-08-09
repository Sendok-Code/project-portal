@props(['title' => 'Dokumen', 'autoprint' => true])
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { size: A4; margin: 2cm; }
    body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: #000; margin: 2cm; }
    .letterhead { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 24px; }
    .letterhead .yayasan { font-size: 11pt; }
    .letterhead h1 { font-size: 15pt; margin: 2px 0; }
    .letterhead p { margin: 2px 0; font-size: 10pt; }
    .doc-title { text-align: center; font-weight: bold; text-decoration: underline; margin: 20px 0 2px; text-transform: uppercase; }
    .doc-subtitle { text-align: center; margin-bottom: 4px; }
    .nomor { text-align: center; margin-bottom: 22px; }
    p.justify { text-align: justify; }
    table.info td { padding: 2px 10px 2px 0; vertical-align: top; }
    ol.legal { padding-left: 20px; }
    ol.legal li { margin-bottom: 6px; text-align: justify; }
    .menetapkan p { margin: 8px 0; text-align: justify; }
    .signature-row { display: flex; justify-content: space-between; margin-top: 40px; }
    .signature-block { text-align: center; width: 45%; }
    .signature-space { height: 70px; }
    .onlyscreen { text-align: right; margin-bottom: 16px; }
    .onlyscreen button { padding: 8px 20px; font-family: sans-serif; font-size: 11pt; cursor: pointer; }
    @media print {
        .onlyscreen { display: none !important; }
        body { margin: 0; }
    }
</style>
</head>
<body>
<div class="onlyscreen">
    <button type="button" onclick="window.print()">Klik Untuk Mencetak</button>
</div>

{{ $slot }}

@if ($autoprint)
<script>window.print();</script>
@endif
</body>
</html>
