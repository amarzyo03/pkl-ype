<?php

use App\Http\Controllers\AdminBimbinganController;
use App\Http\Controllers\authController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\dudiController;
use App\Http\Controllers\guruController;
use App\Http\Controllers\jurusanController;
use App\Http\Controllers\kelasController;
use App\Http\Controllers\mapelController;
use App\Http\Controllers\mappingController;
use App\Http\Controllers\pendaftaranController;
use App\Http\Controllers\siswaController;
use App\Http\Controllers\userController;
use App\Http\Controllers\userGuruController;
use App\Http\Controllers\userSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/auth', [authController::class, 'auth'])->name('auth');
Route::post('/auth/login', [authController::class, 'authLogin'])->name('auth.login');
Route::get('/auth/logout', [authController::class, 'logout'])->name('auth.logout');

// ===== ADMIN ===== ##
Route::middleware(['adminMiddleware'])->group(function () {
    // ==== WORKSPACE ===== ##
    // ==== DASHBOARD ===== ##
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');
    Route::get('/dudi-bimbingan', [AdminBimbinganController::class, 'daftarDudi'])->name('admin.bimbingan.dudi');
    Route::get('/siswa-bimbingan', [AdminBimbinganController::class, 'daftarSiswa'])->name('admin.bimbingan.siswa');

    // ==== MASTER ===== ##
    // ==== PENDAFTARAN ===== ##
    Route::get('/pendaftaran', [pendaftaranController::class, 'index'])->name('pendaftaran');
    Route::get('/pendaftaran/add', [pendaftaranController::class, 'add'])->name('pendaftaran.add');
    Route::post('/pendaftaran/save', [pendaftaranController::class, 'save'])->name('pendaftaran.save');
    Route::get('/pendaftaran/edit/{id}', [pendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/update/{id}', [pendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::delete('/pendaftaran/delete/{id}', [pendaftaranController::class, 'delete'])->name('pendaftaran.delete');
    Route::patch('/pendaftaran/{id}/status', [pendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');
    Route::patch('/pendaftaran/status', [pendaftaranController::class, 'updateSelectedStatuses'])->name('pendaftaran.status.bulk');

    // ==== DUDI ===== ##
    Route::get('/dudi', [dudiController::class, 'index'])->name('dudi');
    Route::get('/dudi/add', [dudiController::class, 'add'])->name('dudi.add');
    Route::post('/dudi/save', [dudiController::class, 'save'])->name('dudi.save');
    Route::get('/dudi/edit/{id}', [dudiController::class, 'edit'])->name('dudi.edit');
    Route::put('/dudi/update/{id}', [dudiController::class, 'update'])->name('dudi.update');
    Route::delete('/dudi/delete/{id}', [dudiController::class, 'delete'])->name('dudi.delete');
    Route::get('/dudi/import', [dudiController::class, 'import'])->name('dudi.import');
    Route::post('/dudi/import', [dudiController::class, 'importStore'])->name('dudi.import.store');
    Route::get('/dudi/export/excel', [dudiController::class, 'exportExcel'])->name('dudi.export.excel');
    Route::get('/dudi/export/pdf', [dudiController::class, 'exportPdf'])->name('dudi.export.pdf');

    // ==== SISWA ===== ##
    Route::get('/siswa', [siswaController::class, 'index'])->name('siswa');
    Route::get('/siswa/add', [siswaController::class, 'add'])->name('siswa.add');
    Route::post('/siswa/save', [siswaController::class, 'save'])->name('siswa.save');
    Route::get('/siswa/edit/{id}', [siswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/update/{id}', [siswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/delete/{id}', [siswaController::class, 'delete'])->name('siswa.delete');
    Route::get('/siswa/import', [siswaController::class, 'import'])->name('siswa.import');
    Route::post('/siswa/import', [siswaController::class, 'importStore'])->name('siswa.import.store');

    // ==== KELAS ===== ##
    Route::get('/kelas', [kelasController::class, 'index'])->name('kelas');
    Route::get('/kelas/add', [kelasController::class, 'add'])->name('kelas.add');
    Route::post('/kelas/save', [kelasController::class, 'save'])->name('kelas.save');
    Route::get('/kelas/edit/{id}', [kelasController::class, 'edit'])->name('kelas.edit');
    Route::put('/kelas/update/{id}', [kelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/delete/{id}', [kelasController::class, 'delete'])->name('kelas.delete');
    Route::get('/kelas/import', [kelasController::class, 'import'])->name('kelas.import');
    Route::post('/kelas/import', [kelasController::class, 'importStore'])->name('kelas.import.store');

    // ==== JURUSAN ===== ##
    Route::get('/jurusan', [jurusanController::class, 'index'])->name('jurusan');
    Route::get('/jurusan/add', [jurusanController::class, 'add'])->name('jurusan.add');
    Route::post('/jurusan/save', [jurusanController::class, 'save'])->name('jurusan.save');
    Route::get('/jurusan/edit/{id}', [jurusanController::class, 'edit'])->name('jurusan.edit');
    Route::put('/jurusan/update/{id}', [jurusanController::class, 'update'])->name('jurusan.update');
    Route::delete('/jurusan/delete/{id}', [jurusanController::class, 'delete'])->name('jurusan.delete');
    Route::get('/jurusan/import', [jurusanController::class, 'import'])->name('jurusan.import');
    Route::post('/jurusan/import', [jurusanController::class, 'importStore'])->name('jurusan.import.store');

    // ==== MAPEL ===== ##
    Route::get('/mapel', [mapelController::class, 'index'])->name('mapel');
    Route::get('/mapel/add', [mapelController::class, 'add'])->name('mapel.add');
    Route::post('/mapel/save', [mapelController::class, 'save'])->name('mapel.save');
    Route::get('/mapel/edit/{id}', [mapelController::class, 'edit'])->name('mapel.edit');
    Route::put('/mapel/update/{id}', [mapelController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/delete/{id}', [mapelController::class, 'delete'])->name('mapel.delete');

    // ==== MAPPING GURU ===== ##
    Route::resource('mapping', mappingController::class)->except(['show']);

    // ==== GURU ===== ##
    Route::get('/guru', [guruController::class, 'index'])->name('guru');
    Route::get('/guru/add', [guruController::class, 'add'])->name('guru.add');
    Route::post('/guru/save', [guruController::class, 'save'])->name('guru.save');
    Route::get('/guru/edit/{id}', [guruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/update/{id}', [guruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/delete/{id}', [guruController::class, 'delete'])->name('guru.delete');
    Route::get('/guru/import', [guruController::class, 'import'])->name('guru.import');
    Route::post('/guru/import', [guruController::class, 'importStore'])->name('guru.import.store');

    // ==== USER ===== ##
    Route::get('/user', [userController::class, 'index'])->name('user');
    Route::get('/user/add', [userController::class, 'add'])->name('user.add');
    Route::post('/user/save', [userController::class, 'save'])->name('user.save');
    Route::get('/user/edit/{id}', [userController::class, 'edit'])->name('user.edit');
    Route::put('/user/update/{id}', [userController::class, 'update'])->name('user.update');
    Route::delete('/user/delete/{id}', [userController::class, 'delete'])->name('user.delete');
    Route::get('/user/import', [userController::class, 'import'])->name('user.import');
    Route::post('/user/import', [userController::class, 'importStore'])->name('user.import.store');
});

// === GURU ===== ##
Route::middleware(['guruMiddleware'])->group(function () {
    // ==== MONITORING ===== ##
    // ==== DASHBOARD ===== ##
    Route::get('/id/guru/dashboard', [userGuruController::class, 'dashboard'])->name('userGuru.dashboard');

    // ==== DAFTAR DUDI ===== ##
    Route::get('/id/guru/daftar-dudi', [userGuruController::class, 'daftarDudi'])->name('userGuru.daftarDudi');

    // ==== DAFTAR SISWA ===== ##
    Route::get('/id/guru/daftar-siswa', [userGuruController::class, 'daftarSiswa'])->name('userGuru.daftarSiswa');

    // ==== TUGAS ===== ##
    Route::get('/id/guru/tugas', [userGuruController::class, 'tugas'])->name('tugas');
    Route::get('/id/guru/tugas/{id}/status', [userGuruController::class, 'statusTugas'])->name('tugas.status');
    Route::get('/id/guru/tugas/add', [userGuruController::class, 'addTugas'])->name('tugas.add');
    Route::post('/id/guru/tugas/save', [userGuruController::class, 'saveTugas'])->name('tugas.save');
    Route::get('/id/guru/tugas/edit/{id}', [userGuruController::class, 'editTugas'])->name('tugas.edit');
    Route::put('/id/guru/tugas/update/{id}', [userGuruController::class, 'updateTugas'])->name('tugas.update');
    Route::delete('/id/guru/tugas/delete/{id}', [userGuruController::class, 'deleteTugas'])->name('tugas.delete');
    Route::get('/id/guru/tugas/{id}/file', [userGuruController::class, 'downloadTugasFile'])->name('tugas.file');
    Route::get('/id/guru/tugas/{id}/pengumpulan/{idSiswa}/file', [userGuruController::class, 'downloadPengumpulanFile'])
        ->name('tugas.pengumpulan.file');

    // ==== ABSENSI ===== ##
    Route::get('/id/guru/absensi', [userGuruController::class, 'absensi'])->name('userGuru.absensi');

    // ==== JURNAL ===== ##
    Route::get('/id/guru/jurnal', [userGuruController::class, 'jurnal'])->name('userGuru.jurnal');
});

// ==== SISWA ===== ##
Route::middleware(['siswaMiddleware'])->group(function () {
    // === WORKSPACE ===== ##
    // === DASHBOARD ===== ##
    Route::get('/id/siswa/dashboard', [userSiswaController::class, 'dashboard'])->name('userSiswa.dashboard');

    // === PENDAFTARAN ===== ##
    Route::get('/id/siswa/pendaftaran', [userSiswaController::class, 'pendaftaran'])->name('userSiswa.pendaftaran');
    Route::post('/id/siswa/pendaftaran', [userSiswaController::class, 'attemptPendaftaran'])->name('userSiswa.pendaftaran.attempt');
    Route::get('/id/siswa/pendaftaran/status', [userSiswaController::class, 'statusPendaftaran'])->name('userSiswa.pendaftaran.status');
    Route::get('/id/siswa/pendaftaran/edit', [userSiswaController::class, 'editPendaftaran'])->name('userSiswa.pendaftaran.edit');
    Route::put('/id/siswa/pendaftaran/update/{id}', [userSiswaController::class, 'updatePendaftaran'])->name('userSiswa.pendaftaran.update');

    // === DAFTAR SISWA ===== ##
    Route::get('/id/siswa/daftar-siswa', [userSiswaController::class, 'daftarSiswa'])->name('userSiswa.daftarSiswa');

    // === TUGAS ===== ##
    Route::get('/id/siswa/tugas', [userSiswaController::class, 'tugas'])->name('userSiswa.tugas');
    Route::get('/id/siswa/tugas/kerjakan/{id}', [userSiswaController::class, 'tugasKerjakan'])->name('userSiswa.tugas.kerjakan');
    Route::post('/id/siswa/tugas/kerjakan/{id}', [userSiswaController::class, 'attemptTugasKerjakan'])->name('userSiswa.tugas.kerjakan.attempt');
    Route::post('/id/siswa/tugas/batalkan/{id}', [userSiswaController::class, 'cancelTugasKerjakan'])->name('userSiswa.tugas.kerjakan.cancel');

    Route::middleware('siswaDudiMiddleware')->group(function () {
        // === ABSENSI ===== ##
        Route::get('/id/siswa/absensi', [userSiswaController::class, 'absensi'])->name('userSiswa.absensi');
        Route::get('/id/siswa/absensi/add', [userSiswaController::class, 'addAbsensi'])->name('userSiswa.absensi.add');
        Route::post('/id/siswa/absensi/save', [userSiswaController::class, 'saveAbsensi'])->name('absensi.save');
        Route::get('/id/siswa/absensi/edit/{id}', [userSiswaController::class, 'editAbsensi'])->name('absensi.edit');
        Route::put('/id/siswa/absensi/update/{id}', [userSiswaController::class, 'updateAbsensi'])->name('absensi.update');

        // === JURNAL ===== ##
        Route::get('/id/siswa/jurnal', [userSiswaController::class, 'jurnal'])->name('userSiswa.jurnal');
        Route::get('/id/siswa/jurnal/add', [userSiswaController::class, 'addJurnal'])->name('userSiswa.jurnal.add');
        Route::post('/id/siswa/jurnal/save', [userSiswaController::class, 'saveJurnal'])->name('userSiswa.jurnal.save');
        Route::get('/id/siswa/jurnal/edit/{id}', [userSiswaController::class, 'editJurnal'])->name('userSiswa.jurnal.edit');
        Route::put('/id/siswa/jurnal/update/{id}', [userSiswaController::class, 'updateJurnal'])->name('userSiswa.jurnal.update');
        Route::delete('/id/siswa/jurnal/delete/{id}', [userSiswaController::class, 'deleteJurnal'])->name('userSiswa.jurnal.delete');
    });
});
