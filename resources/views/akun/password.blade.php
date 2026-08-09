@extends('layouts.admin')

@php
    $isDosen = auth('dosen')->check();
    $updateRoute = $isDosen ? route('dosen.akun.password.update') : route('akun.password.update');
@endphp

@section('title', 'Ubah Password - SIAKAD ' . ($isDosen ? 'Dosen' : 'Mahasiswa'))

@php
    if ($isDosen) {
        $dosen = auth('dosen')->user();
        $navItems = [
            ['label' => 'Dashboard', 'url' => route('dosen.dashboard'), 'active' => false],
            ['label' => 'Kelas Saya', 'url' => route('dosen.kelas.index'), 'active' => false],
            ['label' => 'Penasehat Akademik', 'url' => route('dosen.pa.index'), 'active' => false],
            ['label' => 'Bimbingan TA', 'url' => route('dosen.ta.index'), 'active' => false],
            ['label' => 'Kelas Remedial', 'url' => route('dosen.remedial.index'), 'active' => false],
            ['label' => 'Ujian Kompre', 'url' => route('dosen.kompre.index'), 'active' => false],
            ['label' => 'Hasil Evaluasi', 'url' => route('dosen.evaluasi-hasil.index'), 'active' => false],
            ['label' => 'Ubah Password', 'url' => route('dosen.akun.password.edit'), 'active' => true],
        ];
        $portalName = 'SIAKAD Dosen';
        $userName = $dosen->Nama ?? $dosen->Login;
        $userRole = $dosen->prodi->Nama ?? 'Dosen';
        $logoutRoute = route('dosen.logout');
    } else {
        $mhsw = auth('mhsw')->user();
        $portalName = 'SIAKAD Mahasiswa';
        $userName = $mhsw->Nama ?? $mhsw->MhswID;
        $userRole = $mhsw->prodi->Nama ?? 'Mahasiswa';
        $logoutRoute = route('mahasiswa.logout');
    }
    $initialsSource = trim((string) $userName);
    $userInitials = $initialsSource !== '' ? strtoupper(substr($initialsSource, 0, 1)) : '?';
@endphp

@section('page-title', 'Ubah Password')
@section('page-subtitle', 'Perbarui kata sandi akun Anda')

@section('content')
<div class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant max-w-lg">
    <form method="POST" action="{{ $updateRoute }}" class="space-y-4">
        @csrf
        @method('PUT')
        <x-form.input name="current_password" label="Password Saat Ini" type="password" required />
        <x-form.input name="password" label="Password Baru" type="password" required />
        <x-form.input name="password_confirmation" label="Konfirmasi Password Baru" type="password" required />
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Simpan Password</button>
        </div>
    </form>
</div>
@endsection
