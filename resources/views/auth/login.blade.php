@extends('layouts.guest')

@section('title', 'Login - SIAKAD')

@php($portalName = 'SIAKAD')

@section('subtitle', 'Masuk menggunakan akun Mahasiswa, Dosen, atau Staf')

@section('content')
<form method="POST" action="{{ route('login.store') }}" class="space-y-5">
    @csrf
    <div>
        <label for="Login" class="block font-label-md text-label-md text-on-surface mb-1.5">Login / NIM / NIDN</label>
        <input type="text" name="Login" id="Login" value="{{ old('Login') }}" required autofocus
            class="w-full px-4 py-2.5 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-md text-body-md">
    </div>
    <div>
        <label for="password" class="block font-label-md text-label-md text-on-surface mb-1.5">Kata Sandi</label>
        <input type="password" name="password" id="password" required
            class="w-full px-4 py-2.5 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-md text-body-md">
    </div>
    <label class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
        <input type="checkbox" name="remember" class="rounded border-outline-variant text-secondary focus:ring-secondary">
        Ingat saya
    </label>
    <button type="submit" class="w-full py-2.5 bg-secondary text-white rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity">
        Masuk
    </button>
</form>
@endsection
