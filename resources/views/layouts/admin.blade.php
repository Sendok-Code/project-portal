<!DOCTYPE html>
<html lang="id" class="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'SIAKAD')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">try{
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "inverse-primary": "#bec6e0",
                    "on-tertiary-fixed": "#271901",
                    "secondary-fixed": "#d8e2ff",
                    "surface-dim": "#cbdbf5",
                    "error": "#ba1a1a",
                    "surface-tint": "#565e74",
                    "outline-variant": "#c3cadb",
                    "on-tertiary": "#ffffff",
                    "surface-container-high": "#d6e0f5",
                    "on-primary": "#ffffff",
                    "on-secondary-container": "#fefcff",
                    "on-error-container": "#93000a",
                    "primary-container": "#131b2e",
                    "tertiary-container": "#271901",
                    "primary": "#000000",
                    "on-surface": "#101827",
                    "on-primary-container": "#7c839b",
                    "on-secondary-fixed": "#001a42",
                    "surface-container": "#dfe7f7",
                    "background": "#eef1f8",
                    "tertiary-fixed-dim": "#dec29a",
                    "on-surface-variant": "#4b5468",
                    "on-primary-fixed-variant": "#3f465c",
                    "error-container": "#ffdad6",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed-variant": "#574425",
                    "on-tertiary-container": "#98805d",
                    "tertiary-fixed": "#fcdeb5",
                    "surface": "#eef1f8",
                    "on-background": "#101827",
                    "surface-bright": "#f8f9ff",
                    "secondary": "#4338ca",
                    "primary-fixed": "#dae2fd",
                    "surface-container-low": "#e6ebf8",
                    "on-secondary-fixed-variant": "#004395",
                    "inverse-on-surface": "#eaf1ff",
                    "outline": "#6b7288",
                    "inverse-surface": "#213145",
                    "on-error": "#ffffff",
                    "tertiary": "#000000",
                    "surface-container-highest": "#ccd7f0",
                    "secondary-container": "#4f46e5",
                    "secondary-fixed-dim": "#adc6ff",
                    "primary-fixed-dim": "#bec6e0",
                    "on-secondary": "#ffffff",
                    "on-primary-fixed": "#131b2e",
                    "surface-variant": "#d3e4fe",
                    "sidebar": "#151c2c",
                    "sidebar-hover": "#1f2a40",
                    "sidebar-text": "#aab4c8",
                    "sidebar-border": "#252f45"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "gutter": "20px",
                    "stack-md": "14px",
                    "stack-lg": "28px",
                    "container-max": "1280px",
                    "card-padding": "20px",
                    "stack-sm": "8px",
                    "margin-x": "28px"
            },
            "fontFamily": {
                    "label-sm": ["Inter"],
                    "headline-lg-mobile": ["Inter"],
                    "display-lg": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-md": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-md": ["Inter"],
                    "headline-sm": ["Inter"],
                    "body-sm": ["Inter"],
                    "body-lg": ["Inter"]
            },
            "fontSize": {
                    "label-sm": ["11px", {"lineHeight": "1.2", "letterSpacing": "0.04em", "fontWeight": "600"}],
                    "headline-lg-mobile": ["20px", {"lineHeight": "1.25", "fontWeight": "600"}],
                    "display-lg": ["36px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "headline-lg": ["23px", {"lineHeight": "1.25", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-md": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "label-md": ["12.5px", {"lineHeight": "1.2", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "headline-md": ["18px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "headline-sm": ["15px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "body-sm": ["12.5px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "body-lg": ["15px", {"lineHeight": "1.6", "fontWeight": "400"}]
            }
          },
        },
      }
    }catch(_e){}</script>
@stack('styles')
<style>[x-cloak] { display: none !important; }</style>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
</head>
@php
    // Admin views historically hardcoded placeholder $userName/$userInitials/
    // $userRole/$logoutRoute (e.g. 'Administrator'/'AD') since there was no
    // real staff-auth session to read from. Now that one exists, prefer the
    // authenticated karyawan's real identity here — in one place — rather
    // than editing every admin view that still sets those placeholders.
    $staffUser = auth('karyawan')->user();
    if ($staffUser) {
        $userName = $staffUser->Nama;
        $userRole = $staffUser->level->Nama ?? 'Staf';
        $userInitials = mb_strtoupper(mb_substr($staffUser->Nama, 0, 2));
        $logoutRoute = route('staff.logout');
    }

    // Sidebar module map for the staff/admin area. Built once here rather
    // than per-view (as the old flat $navItems arrays were) since the
    // sitemap itself doesn't change per page — only which entry is active.
    // "match" entries are route-name glob patterns checked against the
    // current request to compute active/expanded state.
    if ($staffUser) {
        $routeIs = fn (array $patterns) => request()->routeIs(...$patterns);

        $adminNav = [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'match' => ['admin.dashboard']],
            ['key' => 'mahasiswa', 'label' => 'Mahasiswa', 'icon' => 'school', 'match' => ['mahasiswa.*', 'status-cuti.*', 'status-mhsw.*', 'transkrip.*', 'wisuda.*', 'wisudawan-admin.*', 'wisuda-prasyarat.*', 'wisuda-dokumen.*', 'alumni.*', 'ktm.*', 'mahasiswa-baru.*', 'mhsw-pindahan.*', 'konversi-pindahan.*'], 'items' => [
                ['label' => 'Data Mahasiswa', 'route' => 'mahasiswa.index'],
                ['label' => 'Cuti Akademik', 'route' => 'status-cuti.index'],
                ['label' => 'Status Mahasiswa (DO)', 'route' => 'status-mhsw.index'],
                ['label' => 'Pindah Program Studi', 'route' => 'mhsw-pindahan.prodi.index'],
                ['label' => 'Pindah Program', 'route' => 'mhsw-pindahan.program.index'],
                ['label' => 'Konversi Nilai Pindahan', 'route' => 'konversi-pindahan.index'],
                ['label' => 'Periode Wisuda', 'route' => 'wisuda.index'],
                ['label' => 'Prasyarat Wisuda', 'route' => 'wisuda-prasyarat.index'],
                ['label' => 'Alumni', 'route' => 'alumni.index'],
            ]],
            ['key' => 'akademik', 'label' => 'Akademik', 'icon' => 'menu_book', 'match' => ['matakuliah.*', 'jadwal.*', 'jadwal-nilai.*', 'kelas.*', 'tahun.*', 'ta-admin.*', 'kompre*', 'praktek-kerja-admin.*', 'remedial.*', 'matrikulasi.*', 'matri-mata-uji.*', 'presensi-admin.*', 'batch-krs.*', 'keskul-katalog.*', 'keskul-admin.*', 'dosen-evaluasi*', 'ujian.*', 'laporan-akademik.*'], 'items' => [
                ['label' => 'Mata Kuliah', 'route' => 'matakuliah.index'],
                ['label' => 'Jadwal Kuliah', 'route' => 'jadwal.index'],
                ['label' => 'Jadwal Nilai (Finalisasi)', 'route' => 'jadwal-nilai.index'],
                ['label' => 'Kelas', 'route' => 'kelas.index'],
                ['label' => 'Tahun Akademik', 'route' => 'tahun.index'],
                ['label' => 'Ujian UTS', 'route' => 'ujian.index', 'params' => ['jenis' => 'uts']],
                ['label' => 'Ujian UAS', 'route' => 'ujian.index', 'params' => ['jenis' => 'uas']],
                ['label' => 'TA/Skripsi', 'route' => 'ta-admin.index'],
                ['label' => 'Setup Mata Uji Kompre', 'route' => 'kompre-mata-uji.index'],
                ['label' => 'Komprehensif', 'route' => 'kompre-admin.index'],
                ['label' => 'Praktek Kerja', 'route' => 'praktek-kerja-admin.index'],
                ['label' => 'Remedial', 'route' => 'remedial.index'],
                ['label' => 'Matrikulasi', 'route' => 'matrikulasi.index'],
                ['label' => 'Mata Uji Matrikulasi', 'route' => 'matri-mata-uji.index'],
                ['label' => 'Presensi Administrasi', 'route' => 'presensi-admin.index'],
                ['label' => 'Batch KRS', 'route' => 'batch-krs.index'],
                ['label' => 'Katalog Keskul', 'route' => 'keskul-katalog.unsur'],
                ['label' => 'Persetujuan Keskul', 'route' => 'keskul-admin.index'],
                ['label' => 'Kategori Evaluasi Dosen', 'route' => 'dosen-evaluasi-kategori.index'],
                ['label' => 'Butir Evaluasi Dosen', 'route' => 'dosen-evaluasi-butir.index'],
                ['label' => 'Hasil Evaluasi Dosen', 'route' => 'dosen-evaluasi.index'],
                ['label' => 'Laporan Akademik', 'route' => 'laporan-akademik.index'],
            ]],
            ['key' => 'keuangan', 'label' => 'Keuangan', 'icon' => 'payments', 'match' => ['bipot*', 'tagihan.*', 'pembayaran.*', 'laporan-keuangan.*'], 'items' => [
                ['label' => 'Skema Biaya', 'route' => 'bipot.index'],
                ['label' => 'Kategori Biaya', 'route' => 'bipot-nama.index'],
                ['label' => 'Tagihan & Cicilan', 'route' => 'tagihan.index'],
                ['label' => 'Generate Tagihan Massal', 'route' => 'tagihan.generate.form'],
                ['label' => 'Pembayaran', 'route' => 'pembayaran.index'],
                ['label' => 'Laporan Keuangan', 'route' => 'laporan-keuangan.index'],
            ]],
            ['key' => 'dosen', 'label' => 'Dosen', 'icon' => 'diversity_3', 'route' => 'dosen.index', 'match' => ['dosen.*']],
            ['key' => 'pmb', 'label' => 'PMB', 'icon' => 'assignment_ind', 'match' => ['aplikan.*', 'pmb.*', 'pmbperiod.*'], 'items' => [
                ['label' => 'Aplikan', 'route' => 'aplikan.index'],
                ['label' => 'Mahasiswa Baru (PMB)', 'route' => 'pmb.index'],
                ['label' => 'Periode PMB', 'route' => 'pmbperiod.index'],
            ]],
            ['key' => 'master', 'label' => 'Master Data', 'icon' => 'inventory_2', 'match' => ['fakultas.*', 'prodi.*', 'program.*', 'jenjang.*', 'kurikulum.*', 'konsentrasi.*', 'kampus.*', 'ruang.*', 'rekening.*', 'identitas.*', 'pejabat.*', 'jenislibur.*', 'harilibur.*', 'jenismk.*', 'jeniskurikulum.*', 'jenispilihan.*', 'jenispresensi.*', 'nilai.*', 'gradeipk.*', 'bipotref.*', 'biayamhswref.*', 'kknnagari.*', 'propinsi.*', 'skpi-pt.*', 'skpi-prodi.*'], 'items' => [
                ['label' => 'Fakultas', 'route' => 'fakultas.index'],
                ['label' => 'Program Studi', 'route' => 'prodi.index'],
                ['label' => 'Program (Jenjang)', 'route' => 'program.index'],
                ['label' => 'Jenjang', 'route' => 'jenjang.index'],
                ['label' => 'Kurikulum', 'route' => 'kurikulum.index'],
                ['label' => 'Konsentrasi', 'route' => 'konsentrasi.index'],
                ['label' => 'Kampus', 'route' => 'kampus.index'],
                ['label' => 'Ruang', 'route' => 'ruang.index'],
                ['label' => 'Rekening', 'route' => 'rekening.index'],
                ['label' => 'Identitas Institusi', 'route' => 'identitas.edit'],
                ['label' => 'Pejabat', 'route' => 'pejabat.index'],
                ['label' => 'Jenis Libur', 'route' => 'jenislibur.index'],
                ['label' => 'Kalender Libur', 'route' => 'harilibur.index'],
                ['label' => 'Jenis MK', 'route' => 'jenismk.index'],
                ['label' => 'Jenis Kurikulum', 'route' => 'jeniskurikulum.index'],
                ['label' => 'Jenis Pilihan MK', 'route' => 'jenispilihan.index'],
                ['label' => 'Skala Nilai', 'route' => 'nilai.index'],
                ['label' => 'Grade IPK (UKT)', 'route' => 'gradeipk.index'],
                ['label' => 'Referensi BIPOT', 'route' => 'bipotref.index'],
                ['label' => 'Referensi Biaya', 'route' => 'biayamhswref.index'],
                ['label' => 'KKN Nagari', 'route' => 'kknnagari.index'],
                ['label' => 'Propinsi & Kabupaten/Kota', 'route' => 'propinsi.index'],
                ['label' => 'Jenis Presensi', 'route' => 'jenispresensi.index'],
                ['label' => 'Teks SKPI Institusi', 'route' => 'skpi-pt.edit'],
                ['label' => 'Teks SKPI Prodi', 'route' => 'skpi-prodi.index'],
            ]],
        ];

        if ($staffUser->isSuperuser()) {
            $adminNav[] = ['key' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => 'admin_panel_settings', 'match' => ['karyawan.*', 'level.*'], 'items' => [
                ['label' => 'Akun Staf', 'route' => 'karyawan.index'],
                ['label' => 'Level Akses', 'route' => 'level.index'],
            ]];
        }

        // Compute active state + which group should start expanded.
        $activeGroupKey = null;
        foreach ($adminNav as $i => $group) {
            $adminNav[$i]['active'] = $routeIs($group['match']);
            if ($adminNav[$i]['active'] && isset($group['items'])) {
                $activeGroupKey = $group['key'];
            }
            if (isset($group['items'])) {
                foreach ($group['items'] as $j => $item) {
                    $adminNav[$i]['items'][$j]['active'] = request()->fullUrlIs(route($item['route'], $item['params'] ?? []).'*')
                        || request()->url() === route($item['route'], $item['params'] ?? []);
                }
            }
        }
    }

    // Mahasiswa topnav — grouped into dropdown submenus (13 routes is too
    // many for a flat single-row nav). Built once here, same reasoning as
    // $adminNav above, rather than each of the 17 student-facing views
    // hand-maintaining its own flat $navItems array (several had drifted
    // out of sync / gone stale before this).
    $mhswUser = auth('mhsw')->user();
    if ($mhswUser) {
        $routeIs = fn (array $patterns) => request()->routeIs(...$patterns);

        $mhswNav = [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'mahasiswa.dashboard', 'match' => ['mahasiswa.dashboard']],
            ['key' => 'akademik', 'label' => 'Akademik', 'match' => ['krs.*', 'khs.*', 'kartu-ujian.*', 'evaluasi-dosen.*', 'ktm.*'], 'items' => [
                ['label' => 'KRS', 'route' => 'krs.index'],
                ['label' => 'KHS', 'route' => 'khs.index'],
                ['label' => 'Kartu Ujian', 'route' => 'kartu-ujian.index'],
                ['label' => 'Evaluasi Dosen', 'route' => 'evaluasi-dosen.index'],
                ['label' => 'KTM', 'route' => 'ktm.own'],
            ]],
            ['key' => 'kemahasiswaan', 'label' => 'Kemahasiswaan', 'match' => ['kkn.*', 'wisudawan.*', 'ajuan-cuti.*', 'keskul.*', 'alumni-profile.*', 'biodata.*', 'akun.*', 'remedial-mhsw.*'], 'items' => [
                ['label' => 'KKN', 'route' => 'kkn.index'],
                ['label' => 'Wisuda', 'route' => 'wisudawan.index'],
                ['label' => 'Cuti Akademik', 'route' => 'ajuan-cuti.index'],
                ['label' => 'Keskul', 'route' => 'keskul.index'],
                ['label' => 'Profil Alumni', 'route' => 'alumni-profile.index'],
                ['label' => 'Biodata', 'route' => 'biodata.edit'],
                ['label' => 'Kelas Remedial', 'route' => 'remedial-mhsw.index'],
                ['label' => 'Ubah Password', 'route' => 'akun.password.edit'],
            ]],
            ['key' => 'ta-karir', 'label' => 'TA & Karir', 'match' => ['ta.*', 'praktek-kerja.*'], 'items' => [
                ['label' => 'TA / Skripsi', 'route' => 'ta.index'],
                ['label' => 'Praktek Kerja', 'route' => 'praktek-kerja.index'],
            ]],
            ['key' => 'tagihan', 'label' => 'Tagihan', 'route' => 'tagihan-mhsw.index', 'match' => ['tagihan-mhsw.*']],
        ];

        foreach ($mhswNav as $i => $group) {
            $mhswNav[$i]['active'] = $routeIs($group['match']);
        }
    }
@endphp
<body class="min-h-screen flex bg-background"
    @if ($staffUser)
    x-data="{ sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }"
    x-effect="localStorage.setItem('sidebarCollapsed', sidebarCollapsed)"
    @endif
>
@if ($staffUser)
<button type="button" @click="sidebarCollapsed = false" x-show="sidebarCollapsed" x-cloak
    class="fixed left-0 top-1/2 -translate-y-1/2 z-40 bg-sidebar text-white px-1.5 py-3 rounded-r-lg shadow-lg hover:bg-sidebar-hover transition-colors"
    title="Tampilkan menu">
    <span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
<aside class="shrink-0 bg-sidebar flex flex-col h-screen sticky top-0 overflow-hidden transition-all duration-200"
    :class="sidebarCollapsed ? 'w-0' : 'w-64'" x-data="{ openGroup: '{{ $activeGroupKey }}' }">
    <div class="w-64 flex flex-col h-full overflow-y-auto">
    <div class="px-5 py-5 border-b border-sidebar-border flex items-center justify-between">
        <span class="font-headline-sm text-headline-sm font-bold text-white">{{ $portalName ?? 'SIAKAD' }}</span>
        <button type="button" @click="sidebarCollapsed = true" class="text-sidebar-text hover:text-white p-1 rounded transition-colors" title="Sembunyikan menu">
            <span class="material-symbols-outlined text-lg">menu_open</span>
        </button>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-0.5">
        @foreach ($adminNav as $group)
            @if (isset($group['route']))
                <a href="{{ route($group['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label-md text-label-md transition-colors {{ $group['active'] ? 'bg-secondary text-white' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
                    <span class="material-symbols-outlined text-lg">{{ $group['icon'] }}</span>
                    {{ $group['label'] }}
                </a>
            @else
                <div>
                    <button type="button" @click="openGroup = openGroup === '{{ $group['key'] }}' ? '' : '{{ $group['key'] }}'" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg font-label-md text-label-md transition-colors {{ $group['active'] ? 'text-white' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-lg">{{ $group['icon'] }}</span>
                            {{ $group['label'] }}
                        </span>
                        <span class="material-symbols-outlined text-base transition-transform duration-200" :class="openGroup === '{{ $group['key'] }}' ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="openGroup === '{{ $group['key'] }}'" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-sidebar-border space-y-0.5">
                        @foreach ($group['items'] as $item)
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="block px-3 py-1.5 rounded-md font-body-sm text-body-sm transition-colors {{ $item['active'] ? 'text-white font-medium bg-sidebar-hover' : 'text-sidebar-text hover:text-white' }}">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>
    <div class="px-3 py-4 border-t border-sidebar-border">
        <div class="flex items-center gap-3 px-2">
            <div class="h-9 w-9 rounded-full bg-secondary text-white flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
                {{ $userInitials ?? '?' }}
            </div>
            <div class="flex-1 min-w-0 leading-tight">
                <div class="font-label-md text-label-md text-white truncate">{{ $userName ?? 'Pengguna' }}</div>
                <div class="font-body-sm text-body-sm text-sidebar-text truncate">{{ $userRole ?? '' }}</div>
            </div>
            @isset($logoutRoute)
            <form method="POST" action="{{ $logoutRoute }}">
                @csrf
                <button type="submit" class="material-symbols-outlined text-sidebar-text hover:text-white p-1.5 rounded-full transition-colors" title="Keluar">logout</button>
            </form>
            @endisset
        </div>
    </div>
    </div>
</aside>
@endif
<div class="flex-1 flex flex-col min-w-0">
@unless ($staffUser)
<!-- TopNavBar (mahasiswa/dosen self-service portals — unchanged flat nav) -->
<header class="bg-surface-bright dark:bg-surface-bright shadow-sm border-b border-outline-variant sticky top-0 z-50">
<div class="flex justify-between items-center h-[64px] px-margin-x w-full max-w-container-max mx-auto">
<div class="flex items-center gap-8">
<span class="font-headline-md text-headline-md font-bold text-on-surface cursor-default">{{ $portalName ?? 'SIAKAD' }}</span>
<nav class="hidden md:flex gap-1 items-center">
@if (isset($mhswNav))
    @foreach ($mhswNav as $group)
        @if (isset($group['route']))
            <a href="{{ route($group['route']) }}" class="{{ $group['active'] ? 'text-secondary font-bold' : 'text-on-surface-variant font-medium hover:text-secondary hover:bg-surface-container-low' }} font-body-md text-body-md transition-colors px-3 py-2 rounded cursor-pointer">{{ $group['label'] }}</a>
        @else
            <div class="relative" x-data="{ open: false }">
                <button type="button" @click="open = !open" @click.outside="open = false"
                    class="{{ $group['active'] ? 'text-secondary font-bold' : 'text-on-surface-variant font-medium hover:text-secondary hover:bg-surface-container-low' }} font-body-md text-body-md transition-colors px-3 py-2 rounded cursor-pointer flex items-center gap-1">
                    {{ $group['label'] }}
                    <span class="material-symbols-outlined text-base transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" x-cloak x-transition
                    class="absolute left-0 mt-1 w-56 bg-surface-bright rounded-lg shadow-lg border border-outline-variant py-2 z-50">
                    @foreach ($group['items'] as $item)
                        <a href="{{ route($item['route']) }}" @click="open = false"
                            class="block px-4 py-2 font-body-sm text-body-sm transition-colors {{ request()->routeIs($item['route'].'*') ? 'text-secondary font-semibold bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
@else
    @foreach (($navItems ?? []) as $item)
        <a href="{{ $item['url'] }}" class="{{ ($item['active'] ?? false) ? 'text-secondary font-bold border-b-2 border-secondary pb-1' : 'text-on-surface-variant font-medium hover:text-secondary hover:bg-surface-container-low' }} font-body-md text-body-md transition-colors px-2 py-1 rounded cursor-pointer active:opacity-80 transition-all duration-200">{{ $item['label'] }}</a>
    @endforeach
@endif
</nav>
</div>
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
{{ $userInitials ?? '?' }}
</div>
<div class="hidden sm:flex flex-col leading-tight">
<span class="font-label-md text-label-md text-on-surface">{{ $userName ?? 'Pengguna' }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">{{ $userRole ?? '' }}</span>
</div>
@isset($logoutRoute)
<form method="POST" action="{{ $logoutRoute }}">
    @csrf
    <button type="submit" class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-surface-container-low hover:text-error rounded-full transition-colors" title="Keluar">logout</button>
</form>
@endisset
</div>
</div>
</header>
@endunless
<main class="flex-grow w-full max-w-container-max mx-auto px-margin-x py-stack-lg" x-data="{ createOpen: false }">
@if (session('status'))
<div class="mb-stack-md p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 font-body-sm text-body-sm">
    {{ session('status') }}
</div>
@endif
@if ($errors->any())
<div class="mb-stack-md p-4 rounded-lg bg-error-container border border-error text-on-error-container font-body-sm text-body-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg gap-4">
<div>
<h1 class="{{ $staffUser ? 'font-headline-lg text-headline-lg' : 'font-headline-md text-headline-md' }} text-on-surface mb-2">@yield('page-title')</h1>
<p class="font-body-md text-body-md text-on-surface-variant">@yield('page-subtitle')</p>
</div>
@hasSection('page-actions')
<div class="flex gap-3">
@yield('page-actions')
</div>
@endif
</div>

@yield('content')
</main>
<!-- Footer -->
<footer class="bg-surface-container dark:bg-surface-container-high border-t border-outline-variant">
<div class="flex flex-col md:flex-row justify-between items-center py-stack-md px-margin-x w-full max-w-container-max mx-auto">
<div class="mb-4 md:mb-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">{{ $portalName ?? 'SIAKAD' }}</span>
<span class="ml-4 font-label-sm text-label-sm text-on-surface-variant">&copy; {{ date('Y') }} Portal Akademik. Hak cipta dilindungi.</span>
</div>
</div>
</footer>
</div>
@stack('scripts')
</body>
</html>
