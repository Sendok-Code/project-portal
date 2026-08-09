@extends('layouts.admin')

@section('title', 'Pembayaran ' . $mhsw->Nama . ' - SIAKAD Admin')

@php
    $navItems = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
        ['label' => 'Mahasiswa', 'url' => route('mahasiswa.index'), 'active' => false],
        ['label' => 'Akademik', 'url' => route('matakuliah.index'), 'active' => false],
        ['label' => 'Keuangan', 'url' => route('bipot.index'), 'active' => true],
        ['label' => 'Dosen', 'url' => route('dosen.index'), 'active' => false],
        ['label' => 'PMB', 'url' => route('aplikan.index'), 'active' => false],
    ];
    $portalName = 'SIAKAD Admin';
    $userInitials = 'AD';
    $userName = 'Administrator';
    $userRole = 'Staf BAA/BAK';
@endphp

@section('page-title', 'Pembayaran: ' . $mhsw->Nama)
@section('page-subtitle', $mhsw->MhswID . ' · ' . number_format($pembayaran->total()) . ' transaksi')

@section('page-actions')
<a href="{{ route('tagihan.index', ['MhswID' => $mhsw->MhswID, 'TahunID' => $mhsw->TahunID]) }}" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    Lihat Tagihan
</a>
<button type="button" onclick="document.getElementById('tahun-form').classList.toggle('hidden')" class="flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined text-lg">add</span>
    Catat Pembayaran
</button>
@endsection

@section('content')
<div id="tahun-form" class="hidden bg-white rounded-xl p-4 elevation-1 border border-outline-variant mb-gutter">
    <form method="GET" action="{{ route('pembayaran.create') }}" class="flex flex-wrap gap-3 items-end">
        <input type="hidden" name="MhswID" value="{{ $mhsw->MhswID }}">
        <div class="w-48">
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
            <input type="text" name="TahunID" required value="{{ $mhsw->TahunID }}" class="w-full px-3.5 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-secondary text-white rounded-lg font-label-md text-label-md">Lanjutkan</button>
    </form>
</div>

<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">No. Bukti</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Bank</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Jumlah</th>
                    <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($pembayaran as $p)
                    <tr>
                        <td class="py-3 px-6">
                            <a href="{{ route('pembayaran.show', $p) }}" class="font-label-md text-label-md text-secondary hover:underline">{{ $p->BayarMhswID }}</a>
                        </td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ optional($p->Tanggal)->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="py-3 px-6 font-body-sm text-body-sm text-on-surface-variant">{{ $p->Bank ?: '-' }}</td>
                        <td class="py-3 px-6 text-right font-body-md text-body-md">Rp{{ number_format($p->Jumlah, 0, ',', '.') }}</td>
                        <td class="py-3 px-6 text-right">
                            <form method="POST" action="{{ route('pembayaran.destroy', $p) }}" onsubmit="return confirm('Batalkan pembayaran {{ $p->BayarMhswID }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Batalkan">
                                    <span class="material-symbols-outlined text-lg">undo</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pembayaran->hasPages())
        <div class="p-4 bg-surface-container-low border-t border-outline-variant">{{ $pembayaran->links() }}</div>
    @endif
</div>
@endsection
