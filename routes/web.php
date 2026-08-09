<?php

use App\Http\Controllers\AjuanCutiController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AlumniProfileController;
use App\Http\Controllers\AplikanController;
use App\Http\Controllers\Auth\DosenAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MhswAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\BiayaMhswRefController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\CicilanController;
use App\Http\Controllers\BipotController;
use App\Http\Controllers\BipotItemController;
use App\Http\Controllers\BipotNamaController;
use App\Http\Controllers\BipotRefController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanAkademikController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\DosenEvaluasiButirController;
use App\Http\Controllers\DosenEvaluasiController;
use App\Http\Controllers\DosenEvaluasiHasilController;
use App\Http\Controllers\DosenEvaluasiKategoriController;
use App\Http\Controllers\DosenKelasController;
use App\Http\Controllers\DosenKompreController;
use App\Http\Controllers\DosenPaController;
use App\Http\Controllers\DosenPresensiController;
use App\Http\Controllers\DosenPresensiRemedialController;
use App\Http\Controllers\DosenRemedialController;
use App\Http\Controllers\EvaluasiDosenController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\GradeIPKController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\IdentitasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JadwalNilaiController;
use App\Http\Controllers\JenisKurikulumController;
use App\Http\Controllers\JenisLiburController;
use App\Http\Controllers\JenisMKController;
use App\Http\Controllers\JenisPilihanController;
use App\Http\Controllers\JenisPresensiController;
use App\Http\Controllers\JenjangController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KartuUjianController;
use App\Http\Controllers\KeskulAdminController;
use App\Http\Controllers\KeskulController;
use App\Http\Controllers\KampusController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\KknController;
use App\Http\Controllers\KknNagariController;
use App\Http\Controllers\KeskulKatalogController;
use App\Http\Controllers\KompreAdminController;
use App\Http\Controllers\KompreDokumenController;
use App\Http\Controllers\KompreMataUjiController;
use App\Http\Controllers\KonsentrasiController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\KtmController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\KonversiPindahanController;
use App\Http\Controllers\MahasiswaBaruController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\MatrikulasiController;
use App\Http\Controllers\MatriMataUjiController;
use App\Http\Controllers\MhswPindahanController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\BatchKrsController;
use App\Http\Controllers\PejabatController;
use App\Http\Controllers\PresensiAdminController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PmbController;
use App\Http\Controllers\PmbPeriodController;
use App\Http\Controllers\PraktekKerjaAdminController;
use App\Http\Controllers\PraktekKerjaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PropinsiController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\RemedialController;
use App\Http\Controllers\RemedialMhswController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\SkpiPtController;
use App\Http\Controllers\SkpiProdiController;
use App\Http\Controllers\StatusCutiController;
use App\Http\Controllers\StatusMhswProsesController;
use App\Http\Controllers\TaAdminController;
use App\Http\Controllers\TaController;
use App\Http\Controllers\TaDokumenController;
use App\Http\Controllers\DosenTaController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TagihanMhswController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\TranskripController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\WisudaController;
use App\Http\Controllers\WisudaDokumenController;
use App\Http\Controllers\WisudaPrasyaratController;
use App\Http\Controllers\WisudawanAdminController;
use App\Http\Controllers\WisudawanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Single shared login page for all three account types (mhsw, dosen,
// karyawan) — mirrors legacy loginprc.php's unified login form, which
// checks the one submitted Login/password against all three tables.
Route::middleware('guest:mhsw,dosen,karyawan')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth:mhsw')->group(function () {
    Route::post('/mahasiswa/logout', [MhswAuthController::class, 'destroy'])->name('mahasiswa.logout');
    Route::get('/mahasiswa/dashboard', [DashboardController::class, 'mahasiswa'])->name('mahasiswa.dashboard');

    // KRS (course registration) and KHS (semester transcript) — student-facing.
    Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
    Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
    Route::post('/krs/confirm', [KrsController::class, 'confirm'])->name('krs.confirm');
    Route::delete('/krs/{krs}', [KrsController::class, 'destroy'])->name('krs.destroy');
    Route::get('/krs/{krs}/presensi', [KrsController::class, 'presensi'])->name('krs.presensi');

    Route::get('/khs', [KhsController::class, 'index'])->name('khs.index');
    Route::get('/khs/{khs}', [KhsController::class, 'show'])->name('khs.show');

    // KKN (community service) and Wisuda (graduation) registration — student-facing.
    Route::get('/kkn', [KknController::class, 'index'])->name('kkn.index');
    Route::post('/kkn', [KknController::class, 'store'])->name('kkn.store');
    Route::delete('/kkn/{kkn}', [KknController::class, 'destroy'])->name('kkn.destroy');

    Route::get('/wisudawan', [WisudawanController::class, 'index'])->name('wisudawan.index');
    Route::post('/wisudawan', [WisudawanController::class, 'store'])->name('wisudawan.store');
    Route::get('/wisudawan/{wisudawan}', [WisudawanController::class, 'show'])->name('wisudawan.show');
    Route::delete('/wisudawan/{wisudawan}', [WisudawanController::class, 'destroy'])->name('wisudawan.destroy');

    // Cuti akademik (academic leave) — student-facing request.
    Route::get('/cuti', [AjuanCutiController::class, 'index'])->name('ajuan-cuti.index');
    Route::post('/cuti', [AjuanCutiController::class, 'store'])->name('ajuan-cuti.store');

    // Transkrip resmi (official transcript) — student's own, printable.
    Route::get('/transkrip', [TranskripController::class, 'own'])->name('transkrip.own');

    // KTM (kartu tanda mahasiswa) — student's own, printable.
    Route::get('/ktm', [KtmController::class, 'own'])->name('ktm.own');

    // EDOM (evaluasi dosen oleh mahasiswa) — student-facing.
    Route::get('/evaluasidosen', [EvaluasiDosenController::class, 'index'])->name('evaluasi-dosen.index');
    Route::get('/evaluasidosen/{krs}', [EvaluasiDosenController::class, 'create'])->name('evaluasi-dosen.create');
    Route::post('/evaluasidosen/{krs}', [EvaluasiDosenController::class, 'store'])->name('evaluasi-dosen.store');

    // Kartu ujian (exam admission card) — student's own, printable.
    Route::get('/kartuujian', [KartuUjianController::class, 'index'])->name('kartu-ujian.index');
    Route::get('/kartuujian/{jenis}/{krs}', [KartuUjianController::class, 'show'])->name('kartu-ujian.show');

    // TA/Skripsi (thesis) — student's own registration + status.
    Route::get('/ta', [TaController::class, 'index'])->name('ta.index');
    Route::post('/ta', [TaController::class, 'store'])->name('ta.store');

    // Praktek Kerja (KP/PKL) — student's own registration + status.
    Route::get('/praktek-kerja', [PraktekKerjaController::class, 'index'])->name('praktek-kerja.index');
    Route::post('/praktek-kerja', [PraktekKerjaController::class, 'store'])->name('praktek-kerja.store');

    // Tagihan (billing) self-service — read-only, payment stays staff-entered.
    Route::get('/tagihan-saya', [TagihanMhswController::class, 'index'])->name('tagihan-mhsw.index');
    Route::get('/tagihan-saya/{tahunId}', [TagihanMhswController::class, 'show'])->name('tagihan-mhsw.show');

    // Keskul (co-curricular activity points) — student self-report.
    Route::get('/keskul', [KeskulController::class, 'index'])->name('keskul.index');
    Route::post('/keskul', [KeskulController::class, 'store'])->name('keskul.store');
    Route::delete('/keskul/{xkul}', [KeskulController::class, 'destroy'])->name('keskul.destroy');

    // Biodata + data orang tua self-service — corrections to data entered
    // once during PMB (see MahasiswaBaruController), without needing staff.
    Route::get('/biodata', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('/biodata', [BiodataController::class, 'updateBiodata'])->name('biodata.update');
    Route::put('/biodata/ortu', [BiodataController::class, 'updateOrtu'])->name('biodata.ortu.update');

    // Ganti password sendiri.
    Route::get('/akun/password', [AkunController::class, 'editPassword'])->name('akun.password.edit');
    Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password.update');

    // Status kelas remedial (perbaikan nilai) sendiri — read-only.
    Route::get('/remedial-saya', [RemedialMhswController::class, 'index'])->name('remedial-mhsw.index');
    Route::get('/propinsi/{propinsiId}/kabupaten', [BiodataController::class, 'kabupaten'])->name('biodata.kabupaten');

    // Alumni self-service profile — reachable by any mhsw-guard session,
    // including graduated students (Mhsw rows persist after graduation).
    Route::get('/alumni-profile', [AlumniProfileController::class, 'index'])->name('alumni-profile.index');
    Route::put('/alumni-profile', [AlumniProfileController::class, 'update'])->name('alumni-profile.update');
    Route::post('/alumni-profile/kerja', [AlumniProfileController::class, 'storeKerja'])->name('alumni-profile.kerja.store');
    Route::delete('/alumni-profile/kerja/{alumniKerja}', [AlumniProfileController::class, 'destroyKerja'])->name('alumni-profile.kerja.destroy');
});

Route::middleware('auth:dosen')->group(function () {
    Route::post('/dosen/logout', [DosenAuthController::class, 'destroy'])->name('dosen.logout');
    Route::get('/dosen/dashboard', [DashboardController::class, 'dosen'])->name('dosen.dashboard');

    // Grading — the lecturer's own classes and the roster-based grade input.
    Route::get('/dosen/kelas', [DosenKelasController::class, 'index'])->name('dosen.kelas.index');
    Route::get('/dosen/kelas/{jadwal}/nilai', [DosenKelasController::class, 'nilai'])->name('dosen.kelas.nilai');
    Route::put('/dosen/kelas/{jadwal}/nilai', [DosenKelasController::class, 'updateNilai'])->name('dosen.kelas.nilai.update');

    // Presensi (attendance) per class session — feeds the "Presensi" grade
    // component and the excessive-absence gate in dosen.kelas.nilai.update.
    Route::get('/dosen/kelas/{jadwal}/presensi', [DosenPresensiController::class, 'index'])->name('dosen.presensi.index');
    Route::post('/dosen/kelas/{jadwal}/presensi', [DosenPresensiController::class, 'store'])->name('dosen.presensi.store');
    Route::get('/dosen/kelas/{jadwal}/presensi/{presensi}', [DosenPresensiController::class, 'show'])->name('dosen.presensi.show');
    Route::put('/dosen/kelas/{jadwal}/presensi/{presensi}', [DosenPresensiController::class, 'updateMhsw'])->name('dosen.presensi.update');

    // Penasehat Akademik (academic advisor) — advisee roster + KRS validation.
    Route::get('/dosen/pa', [DosenPaController::class, 'index'])->name('dosen.pa.index');
    Route::get('/dosen/pa/{khs}', [DosenPaController::class, 'show'])->name('dosen.pa.show');
    Route::put('/dosen/pa/{khs}', [DosenPaController::class, 'update'])->name('dosen.pa.update');

    // Bimbingan TA/Skripsi — advisee roster + supervision log.
    Route::get('/dosen/ta', [DosenTaController::class, 'index'])->name('dosen.ta.index');
    Route::get('/dosen/ta/{ta}', [DosenTaController::class, 'show'])->name('dosen.ta.show');
    Route::post('/dosen/ta/{ta}/bimbingan', [DosenTaController::class, 'storeBimbingan'])->name('dosen.ta.bimbingan.store');

    // Kelas Remedial — the lecturer's own remedial (retake) classes, plus
    // their presensi (grading stays staff-only, via RemedialController).
    Route::get('/dosen/remedial', [DosenRemedialController::class, 'index'])->name('dosen.remedial.index');
    Route::get('/dosen/remedial/{remedial}/presensi', [DosenPresensiRemedialController::class, 'index'])->name('dosen.presensi-remedial.index');
    Route::post('/dosen/remedial/{remedial}/presensi', [DosenPresensiRemedialController::class, 'store'])->name('dosen.presensi-remedial.store');
    Route::get('/dosen/remedial/{remedial}/presensi/{presensi}', [DosenPresensiRemedialController::class, 'show'])->name('dosen.presensi-remedial.show');
    Route::put('/dosen/remedial/{remedial}/presensi/{presensi}', [DosenPresensiRemedialController::class, 'updateMhsw'])->name('dosen.presensi-remedial.update');

    // Jadwal ujian Komprehensif sebagai penguji — read-only.
    Route::get('/dosen/kompre', [DosenKompreController::class, 'index'])->name('dosen.kompre.index');

    // Hasil evaluasi (EDOM) sendiri, agregat per kelas — read-only.
    Route::get('/dosen/evaluasi', [DosenEvaluasiHasilController::class, 'index'])->name('dosen.evaluasi-hasil.index');

    // Ganti password sendiri.
    Route::get('/dosen/akun/password', [AkunController::class, 'editPassword'])->name('dosen.akun.password.edit');
    Route::put('/dosen/akun/password', [AkunController::class, 'updatePassword'])->name('dosen.akun.password.update');
});

// Staff (BAA/Keuangan/Jurusan/Rektorat) area — differentiated by `LevelID`.
// Every route below this point is staff-only.
Route::middleware('auth:karyawan')->group(function () {
    Route::post('/staff/logout', [StaffAuthController::class, 'destroy'])->name('staff.logout');

    // Staff account + role management — mirrors legacy `sysusr.php`'s
    // LevelID=1 (Superuser) restriction.
    Route::middleware('superuser')->group(function () {
        Route::resource('level', LevelController::class)->except('show');
        Route::resource('karyawan', KaryawanController::class)->except('show');
    });

// Admin/staff dashboard.
Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');

// Data master (reference data used across other modules) — intended for
// BAA/admin staff.
Route::resource('fakultas', FakultasController::class)->parameters([
    'fakultas' => 'fakultas',
]);
Route::resource('prodi', ProdiController::class);
Route::resource('program', ProgramController::class)->except('show');
Route::resource('jenjang', JenjangController::class)->except('show');
Route::resource('kurikulum', KurikulumController::class)->except('show');
Route::resource('konsentrasi', KonsentrasiController::class)->except('show');
Route::resource('kampus', KampusController::class)->except('show')->parameters([
    'kampus' => 'kampus',
]);
Route::resource('ruang', RuangController::class)->except('show');
Route::resource('rekening', RekeningController::class)->except('show');
Route::get('/identitas', [IdentitasController::class, 'edit'])->name('identitas.edit');
Route::put('/identitas', [IdentitasController::class, 'update'])->name('identitas.update');
Route::resource('pejabat', PejabatController::class)->except('show');
Route::resource('jenislibur', JenisLiburController::class)->except('show')->parameters([
    'jenislibur' => 'jenisLibur',
]);
Route::resource('harilibur', HariLiburController::class)->except('show')->parameters([
    'harilibur' => 'hariLibur',
]);
Route::resource('jenismk', JenisMKController::class)->except('show')->parameters([
    'jenismk' => 'jenisMK',
]);
Route::resource('jeniskurikulum', JenisKurikulumController::class)->except('show')->parameters([
    'jeniskurikulum' => 'jenisKurikulum',
]);
Route::resource('jenispilihan', JenisPilihanController::class)->except('show')->parameters([
    'jenispilihan' => 'jenisPilihan',
]);
Route::resource('jenispresensi', JenisPresensiController::class)->except('show');
Route::resource('nilai', NilaiController::class)->except('show');
Route::resource('gradeipk', GradeIPKController::class)->except('show')->parameters([
    'gradeipk' => 'gradeIPK',
]);
Route::resource('bipotref', BipotRefController::class)->except('show')->parameters([
    'bipotref' => 'bipotRef',
]);
Route::resource('biayamhswref', BiayaMhswRefController::class)->except('show')->parameters([
    'biayamhswref' => 'biayaMhswRef',
]);
Route::resource('propinsi', PropinsiController::class)->except('show');

// Keskul (co-curricular activity points) 4-level catalog — Jurusan/BAA staff.
Route::get('/keskul-katalog', [KeskulKatalogController::class, 'unsur'])->name('keskul-katalog.unsur');
Route::post('/keskul-katalog', [KeskulKatalogController::class, 'storeUnsur'])->name('keskul-katalog.unsur.store');
Route::put('/keskul-katalog/{unsur}', [KeskulKatalogController::class, 'updateUnsur'])->name('keskul-katalog.unsur.update');
Route::delete('/keskul-katalog/{unsur}', [KeskulKatalogController::class, 'destroyUnsur'])->name('keskul-katalog.unsur.destroy');

Route::get('/keskul-katalog/{unsur}/sub', [KeskulKatalogController::class, 'subUnsur'])->name('keskul-katalog.subunsur');
Route::post('/keskul-katalog/{unsur}/sub', [KeskulKatalogController::class, 'storeSubUnsur'])->name('keskul-katalog.subunsur.store');
Route::put('/keskul-katalog/sub/{subUnsur}', [KeskulKatalogController::class, 'updateSubUnsur'])->name('keskul-katalog.subunsur.update');
Route::delete('/keskul-katalog/sub/{subUnsur}', [KeskulKatalogController::class, 'destroySubUnsur'])->name('keskul-katalog.subunsur.destroy');

Route::get('/keskul-katalog/sub/{subUnsur}/subsub', [KeskulKatalogController::class, 'subSubUnsur'])->name('keskul-katalog.subsubunsur');
Route::post('/keskul-katalog/sub/{subUnsur}/subsub', [KeskulKatalogController::class, 'storeSubSubUnsur'])->name('keskul-katalog.subsubunsur.store');
Route::put('/keskul-katalog/subsub/{subSubUnsur}', [KeskulKatalogController::class, 'updateSubSubUnsur'])->name('keskul-katalog.subsubunsur.update');
Route::delete('/keskul-katalog/subsub/{subSubUnsur}', [KeskulKatalogController::class, 'destroySubSubUnsur'])->name('keskul-katalog.subsubunsur.destroy');

Route::get('/keskul-katalog/subsub/{subSubUnsur}/butir', [KeskulKatalogController::class, 'butir'])->name('keskul-katalog.butir');
Route::post('/keskul-katalog/subsub/{subSubUnsur}/butir', [KeskulKatalogController::class, 'storeButir'])->name('keskul-katalog.butir.store');
Route::put('/keskul-katalog/butir/{butir}', [KeskulKatalogController::class, 'updateButir'])->name('keskul-katalog.butir.update');
Route::delete('/keskul-katalog/butir/{butir}', [KeskulKatalogController::class, 'destroyButir'])->name('keskul-katalog.butir.destroy');

// Keskul approval — Jurusan/BAA staff.
Route::get('/keskul-admin', [KeskulAdminController::class, 'index'])->name('keskul-admin.index');
Route::get('/keskul-admin/{mhswId}', [KeskulAdminController::class, 'show'])->name('keskul-admin.show');
Route::put('/keskul-admin/proses/{xkul}', [KeskulAdminController::class, 'process'])->name('keskul-admin.process');
Route::resource('tahun', TahunController::class)->except('show');
Route::resource('dosen-evaluasi', DosenEvaluasiController::class)->except('show')->parameters([
    'dosen-evaluasi' => 'dosenEvaluasi',
]);
Route::resource('dosen-evaluasi-kategori', DosenEvaluasiKategoriController::class)->except('show')->parameters([
    'dosen-evaluasi-kategori' => 'dosenEvaluasiKategori',
]);
Route::resource('dosen-evaluasi-butir', DosenEvaluasiButirController::class)->except('show')->parameters([
    'dosen-evaluasi-butir' => 'dosenEvaluasiButir',
]);
Route::resource('kelas', KelasController::class)->except('show')->parameters([
    'kelas' => 'kelas',
]);

// Mahasiswa (student record) management — intended for BAA/admin staff.
Route::resource('mahasiswa', MahasiswaController::class)->parameters([
    'mahasiswa' => 'mhsw',
]);

// Cuti akademik (academic leave) processing and general student status
// changes (incl. DO/dropout) — BAA/admin staff side.
Route::get('/statuscuti', [StatusCutiController::class, 'index'])->name('status-cuti.index');
Route::get('/statuscuti/{statusCuti}/proses', [StatusCutiController::class, 'edit'])->name('status-cuti.edit');
Route::put('/statuscuti/{statusCuti}/proses', [StatusCutiController::class, 'update'])->name('status-cuti.update');

Route::get('/statusmhsw', [StatusMhswProsesController::class, 'index'])->name('status-mhsw.index');
Route::get('/statusmhsw/create', [StatusMhswProsesController::class, 'create'])->name('status-mhsw.create');
Route::post('/statusmhsw', [StatusMhswProsesController::class, 'store'])->name('status-mhsw.store');

// Transkrip resmi (official transcript) — BAA/admin staff can print for any student.
Route::get('/mahasiswa/{mhsw}/transkrip', [TranskripController::class, 'show'])->name('transkrip.show');

// Academic catalog & scheduling — intended for BAA/admin staff.
Route::resource('matakuliah', MataKuliahController::class)->parameters([
    'matakuliah' => 'mataKuliah',
]);
Route::resource('jadwal', JadwalController::class);

// Grade governance (finalisasi/revisi nilai) — Jurusan/BAA staff.
Route::get('/jadwalnilai', [JadwalNilaiController::class, 'index'])->name('jadwal-nilai.index');
Route::put('/jadwalnilai/{jadwal}/finalisasi', [JadwalNilaiController::class, 'finalize'])->name('jadwal-nilai.finalize');
Route::put('/jadwalnilai/{jadwal}/buka', [JadwalNilaiController::class, 'reopen'])->name('jadwal-nilai.reopen');

// UTS/UAS exam scheduling — Jurusan/BAA staff. {jenis} is 'uts' or 'uas'.
Route::get('/ujian/{jenis}', [UjianController::class, 'index'])->name('ujian.index');
Route::post('/ujian/{jenis}/{jadwal}', [UjianController::class, 'store'])->name('ujian.store');
Route::delete('/ujian/{jenis}/{jadwal}', [UjianController::class, 'destroy'])->name('ujian.destroy');

// TA/Skripsi administration — Jurusan/BAA staff.
Route::get('/ta-admin', [TaAdminController::class, 'index'])->name('ta-admin.index');
Route::get('/ta-admin/{ta}', [TaAdminController::class, 'edit'])->name('ta-admin.edit');
Route::put('/ta-admin/{ta}/registrasi', [TaAdminController::class, 'updateRegistrasi'])->name('ta-admin.registrasi');
Route::post('/ta-admin/{ta}/dosen', [TaAdminController::class, 'storeDosen'])->name('ta-admin.dosen.store');
Route::delete('/ta-admin/dosen/{taDosen}', [TaAdminController::class, 'destroyDosen'])->name('ta-admin.dosen.destroy');
Route::put('/ta-admin/{ta}/ujian/{jenis}', [TaAdminController::class, 'updateUjian'])->name('ta-admin.ujian.update');
Route::put('/ta-admin/{ta}/lulus', [TaAdminController::class, 'updateLulus'])->name('ta-admin.lulus');
Route::put('/ta-admin/{ta}/yudisium', [TaAdminController::class, 'updateYudisium'])->name('ta-admin.yudisium');

// Printable TA/Skripsi documents (SK penguji, berita acara, surat pengantar) — Jurusan/BAA staff.
Route::get('/ta-admin/{ta}/dokumen/sk-penguji-proposal', [TaDokumenController::class, 'skPengujiProposal'])->name('ta-dokumen.sk-penguji-proposal');
Route::get('/ta-admin/{ta}/dokumen/sk-penguji-hasil', [TaDokumenController::class, 'skPengujiHasil'])->name('ta-dokumen.sk-penguji-hasil');
Route::get('/ta-admin/{ta}/dokumen/berita-acara-proposal', [TaDokumenController::class, 'beritaAcaraProposal'])->name('ta-dokumen.berita-acara-proposal');
Route::get('/ta-admin/{ta}/dokumen/berita-acara-hasil', [TaDokumenController::class, 'beritaAcaraHasil'])->name('ta-dokumen.berita-acara-hasil');
Route::get('/ta-admin/{ta}/dokumen/form-sk', [TaDokumenController::class, 'formSk'])->name('ta-dokumen.form-sk');
Route::get('/ta-admin/{ta}/dokumen/surat-pengantar', [TaDokumenController::class, 'suratPengantar'])->name('ta-dokumen.surat-pengantar');
Route::put('/ta-admin/{ta}/dokumen/surat-pengantar', [TaDokumenController::class, 'updateSuratPengantar'])->name('ta-dokumen.surat-pengantar.update');

// Komprehensif exam administration — Jurusan/BAA staff.
Route::get('/kompre-mata-uji', [KompreMataUjiController::class, 'index'])->name('kompre-mata-uji.index');
Route::post('/kompre-mata-uji', [KompreMataUjiController::class, 'store'])->name('kompre-mata-uji.store');
Route::put('/kompre-mata-uji/{kompreMataUji}', [KompreMataUjiController::class, 'update'])->name('kompre-mata-uji.update');
Route::delete('/kompre-mata-uji/{kompreMataUji}', [KompreMataUjiController::class, 'destroy'])->name('kompre-mata-uji.destroy');

Route::get('/kompre-admin', [KompreAdminController::class, 'index'])->name('kompre-admin.index');
Route::post('/kompre-admin', [KompreAdminController::class, 'store'])->name('kompre-admin.store');
Route::get('/kompre-admin/{kompre}', [KompreAdminController::class, 'edit'])->name('kompre-admin.edit');
Route::put('/kompre-admin/{kompre}/registrasi', [KompreAdminController::class, 'updateRegistrasi'])->name('kompre-admin.registrasi');
Route::put('/kompre-admin/komponen/{kompreDosen}', [KompreAdminController::class, 'updateKomponen'])->name('kompre-admin.komponen.update');
Route::put('/kompre-admin/{kompre}/lulus', [KompreAdminController::class, 'updateLulus'])->name('kompre-admin.lulus');
Route::delete('/kompre-admin/{kompre}', [KompreAdminController::class, 'destroy'])->name('kompre-admin.destroy');

// Printable Komprehensif documents — Jurusan/BAA staff.
Route::get('/kompre-admin/{kompre}/dokumen/sk-penguji', [KompreDokumenController::class, 'skPenguji'])->name('kompre-dokumen.sk-penguji');
Route::get('/kompre-admin/{kompre}/dokumen/undangan', [KompreDokumenController::class, 'undangan'])->name('kompre-dokumen.undangan');
Route::get('/kompre-admin-cetak/jadwal-per-hari', [KompreDokumenController::class, 'cetakJadwalPerHari'])->name('kompre-dokumen.jadwal-per-hari');
Route::get('/kompre-admin-cetak/formulir', [KompreDokumenController::class, 'cetakFormulir'])->name('kompre-dokumen.formulir');

// Praktek Kerja (KP/PKL) administration — Jurusan/BAA staff.
Route::get('/praktek-kerja-admin', [PraktekKerjaAdminController::class, 'index'])->name('praktek-kerja-admin.index');
Route::get('/praktek-kerja-admin/{praktekKerja}', [PraktekKerjaAdminController::class, 'edit'])->name('praktek-kerja-admin.edit');
Route::put('/praktek-kerja-admin/{praktekKerja}/registrasi', [PraktekKerjaAdminController::class, 'updateRegistrasi'])->name('praktek-kerja-admin.registrasi');
Route::put('/praktek-kerja-admin/{praktekKerja}/lulus', [PraktekKerjaAdminController::class, 'updateLulus'])->name('praktek-kerja-admin.lulus');
Route::delete('/praktek-kerja-admin/{praktekKerja}', [PraktekKerjaAdminController::class, 'destroy'])->name('praktek-kerja-admin.destroy');

// Remedial (grade-improvement retake) administration — Jurusan/BAA staff.
Route::get('/remedial', [RemedialController::class, 'index'])->name('remedial.index');
Route::post('/remedial', [RemedialController::class, 'store'])->name('remedial.store');
Route::get('/remedial/{remedial}', [RemedialController::class, 'edit'])->name('remedial.edit');
Route::put('/remedial/{remedial}', [RemedialController::class, 'update'])->name('remedial.update');
Route::delete('/remedial/{remedial}', [RemedialController::class, 'destroy'])->name('remedial.destroy');
Route::post('/remedial/{remedial}/peserta', [RemedialController::class, 'storePeserta'])->name('remedial.peserta.store');
Route::delete('/remedial/peserta/{krsRemedial}', [RemedialController::class, 'destroyPeserta'])->name('remedial.peserta.destroy');
Route::put('/remedial/{remedial}/nilai', [RemedialController::class, 'updateNilai'])->name('remedial.nilai.update');
Route::put('/remedial/{remedial}/finalisasi', [RemedialController::class, 'finalisasi'])->name('remedial.finalisasi');

// Matrikulasi (bridging-course batch) administration — Jurusan/BAA staff.
// Rebuilt from the DB schema (legacy source is ionCube-encoded/unreadable) —
// see Matrikulasi model docblock.
Route::get('/matrikulasi', [MatrikulasiController::class, 'index'])->name('matrikulasi.index');
Route::post('/matrikulasi', [MatrikulasiController::class, 'store'])->name('matrikulasi.store');
Route::put('/matrikulasi/{matrikulasi}', [MatrikulasiController::class, 'update'])->name('matrikulasi.update');
Route::delete('/matrikulasi/{matrikulasi}', [MatrikulasiController::class, 'destroy'])->name('matrikulasi.destroy');
Route::get('/matrikulasi/{matrikulasi}/peserta', [MatrikulasiController::class, 'show'])->name('matrikulasi.show');
Route::post('/matrikulasi/{matrikulasi}/peserta', [MatrikulasiController::class, 'storePeserta'])->name('matrikulasi.peserta.store');
Route::delete('/matrikulasi/peserta/{mhsw}', [MatrikulasiController::class, 'destroyPeserta'])->name('matrikulasi.peserta.destroy');
Route::put('/matrikulasi/peserta/{mhsw}/hadir', [MatrikulasiController::class, 'updateHadir'])->name('matrikulasi.peserta.hadir');
Route::put('/matrikulasi/peserta/{mhsw}/nilai', [MatrikulasiController::class, 'updateNilai'])->name('matrikulasi.peserta.nilai');

Route::get('/matri-mata-uji', [MatriMataUjiController::class, 'index'])->name('matri-mata-uji.index');
Route::post('/matri-mata-uji', [MatriMataUjiController::class, 'store'])->name('matri-mata-uji.store');
Route::put('/matri-mata-uji/{matriMataUji}', [MatriMataUjiController::class, 'update'])->name('matri-mata-uji.update');
Route::delete('/matri-mata-uji/{matriMataUji}', [MatriMataUjiController::class, 'destroy'])->name('matri-mata-uji.destroy');

// Billing & payments (tagihan/pembayaran) — intended for BAK/keuangan staff.
Route::resource('bipot', BipotController::class);

Route::post('/bipot/{bipot}/items', [BipotItemController::class, 'store'])->name('bipot.items.store');
Route::put('/bipot-item/{bipotItem}', [BipotItemController::class, 'update'])->name('bipot.items.update');
Route::delete('/bipot-item/{bipotItem}', [BipotItemController::class, 'destroy'])->name('bipot.items.destroy');

Route::get('/bipot-nama', [BipotNamaController::class, 'index'])->name('bipot-nama.index');
Route::post('/bipot-nama', [BipotNamaController::class, 'store'])->name('bipot-nama.store');
Route::put('/bipot-nama/{bipotNama}', [BipotNamaController::class, 'update'])->name('bipot-nama.update');
Route::delete('/bipot-nama/{bipotNama}', [BipotNamaController::class, 'destroy'])->name('bipot-nama.destroy');

Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
Route::post('/tagihan', [TagihanController::class, 'store'])->name('tagihan.store');
Route::delete('/tagihan/{tagihan}', [TagihanController::class, 'destroy'])->name('tagihan.destroy');
Route::get('/tagihan-generate', [TagihanController::class, 'generateForm'])->name('tagihan.generate.form');
Route::post('/tagihan-generate', [TagihanController::class, 'generate'])->name('tagihan.generate');

Route::post('/cicilan', [CicilanController::class, 'store'])->name('cicilan.store');
Route::put('/cicilan/{cicilan}/lunas', [CicilanController::class, 'markPaid'])->name('cicilan.lunas');
Route::delete('/cicilan/{cicilan}', [CicilanController::class, 'destroy'])->name('cicilan.destroy');

Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

// Dosen (lecturer record) management and Wisuda (graduation ceremony period)
// management — intended for BAA/admin staff.
Route::resource('dosen', DosenController::class);
Route::resource('wisuda', WisudaController::class);
Route::put('/wisuda/{wisuda}/proses-alumni', [WisudaController::class, 'prosesAlumni'])->name('wisuda.proses-alumni');

// Wisuda clearance checklist master data — Jurusan/BAA staff.
Route::get('/wisuda-prasyarat', [WisudaPrasyaratController::class, 'index'])->name('wisuda-prasyarat.index');
Route::post('/wisuda-prasyarat', [WisudaPrasyaratController::class, 'store'])->name('wisuda-prasyarat.store');
Route::put('/wisuda-prasyarat/{wisudaPrasyarat}', [WisudaPrasyaratController::class, 'update'])->name('wisuda-prasyarat.update');
Route::delete('/wisuda-prasyarat/{wisudaPrasyarat}', [WisudaPrasyaratController::class, 'destroy'])->name('wisuda-prasyarat.destroy');

// Per-wisudawan clearance verification + ijazah numbering — Jurusan/BAA staff.
// Presensi Administrasi (staff-side session edit/delete, roster override,
// cross-class rekap) and Batch KRS (cohort-wide mass enrollment) — BAA/Jurusan staff.
Route::get('/presensi-admin', [PresensiAdminController::class, 'index'])->name('presensi-admin.index');
Route::get('/presensi-admin/rekap', [PresensiAdminController::class, 'rekap'])->name('presensi-admin.rekap');
Route::get('/presensi-admin/{jadwal}', [PresensiAdminController::class, 'show'])->name('presensi-admin.show');
Route::post('/presensi-admin/{jadwal}', [PresensiAdminController::class, 'store'])->name('presensi-admin.store');
Route::get('/presensi-admin/{jadwal}/{presensi}', [PresensiAdminController::class, 'editSession'])->name('presensi-admin.session.edit');
Route::put('/presensi-admin/{jadwal}/{presensi}', [PresensiAdminController::class, 'updateSession'])->name('presensi-admin.session.update');
Route::delete('/presensi-admin/{jadwal}/{presensi}', [PresensiAdminController::class, 'destroySession'])->name('presensi-admin.session.destroy');
Route::put('/presensi-admin/{jadwal}/{presensi}/mhsw', [PresensiAdminController::class, 'updateMhsw'])->name('presensi-admin.session.mhsw');

Route::get('/batch-krs', [BatchKrsController::class, 'index'])->name('batch-krs.index');
Route::post('/batch-krs', [BatchKrsController::class, 'store'])->name('batch-krs.store');

Route::get('/wisudawan-admin/{wisudawan}', [WisudawanAdminController::class, 'edit'])->name('wisudawan-admin.edit');
Route::put('/wisudawan-admin/{wisudawan}/prasyarat', [WisudawanAdminController::class, 'updatePrasyarat'])->name('wisudawan-admin.prasyarat');
Route::put('/wisudawan-admin/{wisudawan}/validasi', [WisudawanAdminController::class, 'validasi'])->name('wisudawan-admin.validasi');
Route::put('/wisudawan-admin/{wisudawan}/pin', [WisudawanAdminController::class, 'updatePin'])->name('wisudawan-admin.pin');

// Printable graduation documents — Jurusan/BAA staff.
Route::get('/wisuda-dokumen/{wisudawan}/ijazah', [WisudaDokumenController::class, 'ijazah'])->name('wisuda-dokumen.ijazah');
Route::get('/wisuda-dokumen/{wisudawan}/transkrip', [WisudaDokumenController::class, 'transkrip'])->name('wisuda-dokumen.transkrip');
Route::get('/wisuda-dokumen/{wisudawan}/skpi', [WisudaDokumenController::class, 'skpi'])->name('wisuda-dokumen.skpi');
Route::get('/wisuda-dokumen/{wisudawan}/berita-acara', [WisudaDokumenController::class, 'beritaAcara'])->name('wisuda-dokumen.berita-acara');
Route::post('/wisuda-dokumen/{wisudawan}/berita-acara', [WisudaDokumenController::class, 'uploadBeritaAcara'])->name('wisuda-dokumen.berita-acara.upload');
Route::get('/wisuda-dokumen/{wisuda}/buku', [WisudaDokumenController::class, 'buku'])->name('wisuda-dokumen.buku');

// SKPI (Diploma Supplement) master text — Jurusan/BAA staff.
Route::get('/skpi-pt', [SkpiPtController::class, 'edit'])->name('skpi-pt.edit');
Route::put('/skpi-pt', [SkpiPtController::class, 'update'])->name('skpi-pt.update');
Route::get('/skpi-prodi', [SkpiProdiController::class, 'index'])->name('skpi-prodi.index');
Route::get('/skpi-prodi/{prodi}', [SkpiProdiController::class, 'edit'])->name('skpi-prodi.edit');
Route::put('/skpi-prodi/{prodi}', [SkpiProdiController::class, 'update'])->name('skpi-prodi.update');

// Alumni roster + employment history — BAA staff.
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
Route::get('/alumni/{alumni}', [AlumniController::class, 'edit'])->name('alumni.edit');
Route::put('/alumni/{alumni}', [AlumniController::class, 'update'])->name('alumni.update');
Route::post('/alumni/{alumni}/kerja', [AlumniController::class, 'storeKerja'])->name('alumni.kerja.store');
Route::delete('/alumni/kerja/{alumniKerja}', [AlumniController::class, 'destroyKerja'])->name('alumni.kerja.destroy');

// KKN placement locations (nagari) — admin/BAA manages these; students
// self-register into them via the separate student-facing Kkn routes.
Route::resource('kknnagari', KknNagariController::class)->parameters([
    'kknnagari' => 'kknNagari',
]);

// PMB (admissions) — admin/PMB staff side only: managing applicant intake,
// exam/verification tracking, and admission periods. The public self-service
// registration portal for applicants is out of scope.
Route::resource('pmbperiod', PmbPeriodController::class)->parameters([
    'pmbperiod' => 'pmbPeriod',
]);

Route::get('/aplikan', [AplikanController::class, 'index'])->name('aplikan.index');
Route::get('/aplikan/{aplikan}', [AplikanController::class, 'show'])->name('aplikan.show');
Route::patch('/aplikan/{aplikan}/status', [AplikanController::class, 'updateStatus'])->name('aplikan.status');

Route::get('/pmb', [PmbController::class, 'index'])->name('pmb.index');
Route::get('/pmb/{pmb}', [PmbController::class, 'show'])->name('pmb.show');
Route::put('/pmb/{pmb}', [PmbController::class, 'update'])->name('pmb.update');

// Mahasiswa Baru pipeline: PMB candidate -> enrolled Mhsw (NIM/KTM/tagihan).
Route::get('/pmb/{pmb}/proses-mahasiswa-baru', [MahasiswaBaruController::class, 'edit'])->name('mahasiswa-baru.edit');
Route::post('/pmb/{pmb}/proses-mahasiswa-baru', [MahasiswaBaruController::class, 'store'])->name('mahasiswa-baru.store');

// Mahasiswa Pindahan: inter-Prodi transfer (new NIM, old record closed) and
// inter-Program transfer (same Prodi, KRS remapped) — BAA/Jurusan staff.
Route::get('/mhsw-pindahan/prodi', [MhswPindahanController::class, 'indexProdi'])->name('mhsw-pindahan.prodi.index');
Route::get('/mhsw-pindahan/prodi/{mhsw}', [MhswPindahanController::class, 'editProdi'])->name('mhsw-pindahan.prodi.edit');
Route::post('/mhsw-pindahan/prodi/{mhsw}', [MhswPindahanController::class, 'storeProdi'])->name('mhsw-pindahan.prodi.store');
Route::get('/mhsw-pindahan/program', [MhswPindahanController::class, 'indexProgram'])->name('mhsw-pindahan.program.index');
Route::get('/mhsw-pindahan/program/{mhsw}', [MhswPindahanController::class, 'editProgram'])->name('mhsw-pindahan.program.edit');
Route::post('/mhsw-pindahan/program/{mhsw}', [MhswPindahanController::class, 'storeProgram'])->name('mhsw-pindahan.program.store');

// Konversi Nilai Pindahan: credit-equivalency entry for transfer students — BAA/Jurusan staff.
Route::get('/konversi-pindahan', [KonversiPindahanController::class, 'index'])->name('konversi-pindahan.index');
Route::get('/konversi-pindahan/{mhsw}', [KonversiPindahanController::class, 'edit'])->name('konversi-pindahan.edit');
Route::post('/konversi-pindahan/{mhsw}', [KonversiPindahanController::class, 'store'])->name('konversi-pindahan.store');
Route::delete('/konversi-pindahan/krs/{krs}', [KonversiPindahanController::class, 'destroy'])->name('konversi-pindahan.destroy');
Route::put('/konversi-pindahan/{mhsw}/finalisasi', [KonversiPindahanController::class, 'finalisasi'])->name('konversi-pindahan.finalisasi');

// Laporan Akademik (BAA) & Laporan Keuangan (BAK) reporting suites — web
// tables rather than PDF/Excel binaries (consistent scope cut throughout
// this port). Both use a generic slug-dispatched report registry.
Route::get('/laporan-akademik', [LaporanAkademikController::class, 'index'])->name('laporan-akademik.index');
Route::get('/laporan-akademik/{report}', [LaporanAkademikController::class, 'show'])->name('laporan-akademik.show');

Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan-keuangan.index');
Route::get('/laporan-keuangan/{report}', [LaporanKeuanganController::class, 'show'])->name('laporan-keuangan.show');

Route::get('/mahasiswa/{mhsw}/ktm', [KtmController::class, 'show'])->name('ktm.show');
}); // end auth:karyawan group
