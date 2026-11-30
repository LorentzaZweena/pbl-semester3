<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengajuanPklController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\DokumenPklController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilMahasiswaController;
use App\Http\Controllers\LaporanNilaiController;

use App\Http\Controllers\AdminProdiController;
use App\Http\Controllers\PembimbingIndustriController;
use App\Http\Controllers\KpsController;
use App\Http\Controllers\DosenController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.superadmin'))->name('dashboard');
});

Route::get('/admin-prodi/dashboard', [AdminProdiController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin_prodi'])
    ->name('adminprodi.dashboard');

Route::middleware(['auth', 'role:kps'])->prefix('kps')->name('kps.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.kps'))->name('dashboard');
});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.mahasiswa'))->name('dashboard');
});

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.dosen'))->name('dashboard');
});

Route::middleware(['auth', 'role:pembimbing_industri'])->prefix('industri')->name('industri.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.industri'))->name('dashboard');
});

Route::get('/mahasiswa/pengajuan', [PengajuanPklController::class, 'index'])->name('mahasiswa.pengajuan');
Route::post('/mahasiswa/pengajuan', [PengajuanPklController::class, 'store'])->name('mahasiswa.pengajuan.store');

Route::get('/mahasiswa/direktori', [PengajuanPklController::class, 'direktori'])->name('mahasiswa.direktori');

Route::get('/mahasiswa/logbook', [LogbookController::class, 'index'])->name('mahasiswa.logbook');
Route::post('/mahasiswa/logbook', [LogbookController::class, 'store'])->name('mahasiswa.logbook.store');

Route::get('/mahasiswa/dokumen', [DokumenPklController::class, 'index'])->name('mahasiswa.dokumen');

Route::post('/mahasiswa/dokumen/upload-form', [DokumenPklController::class, 'uploadForm'])->name('mahasiswa.dokumen.uploadForm');

Route::post('/mahasiswa/dokumen/repository', [DokumenPklController::class, 'storeRepository'])->name('mahasiswa.dokumen.repository');

Route::get('/mahasiswa/notifikasi', [NotifikasiController::class, 'index'])->name('mahasiswa.notifikasi');

Route::post('/mahasiswa/notifikasi/read-all', [NotifikasiController::class, 'markAllRead'])->name('mahasiswa.notifikasi.readAll');

Route::get('/mahasiswa/profil', [ProfilMahasiswaController::class, 'index'])->name('mahasiswa.profil');

Route::post('/mahasiswa/profil/update', [ProfilMahasiswaController::class, 'update'])->name('mahasiswa.profil.update');

Route::post('/mahasiswa/profil/password', [ProfilMahasiswaController::class, 'updatePassword'])->name('mahasiswa.profil.password');

Route::get('/mahasiswa/laporan', [LaporanNilaiController::class, 'index'])->name('mahasiswa.laporan');

Route::get('/mahasiswa/laporan/pratinjau', [LaporanNilaiController::class, 'pratinjau'])->name('mahasiswa.laporan.pratinjau');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin_prodi'])->group(function () {
    Route::get('/dashboard', [AdminProdiController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [AdminProdiController::class, 'pengajuan'])->name('pengajuan');
    Route::post('/pengajuan/{id}/verifikasi', [AdminProdiController::class, 'verifikasiPengajuan'])->name('pengajuan.verifikasi');
    Route::get('/dosen', [AdminProdiController::class, 'dosen'])->name('dosen');
    Route::post('/dosen/{nip}/kuota', [AdminProdiController::class, 'updateKuotaDosen'])->name('dosen.kuota');
    Route::get('/monitoring', [AdminProdiController::class, 'monitoring'])->name('monitoring');
});

Route::prefix('industri')->name('industri.')->middleware(['auth', 'role:pembimbing_industri'])->group(function () {
    Route::get('/dashboard', [PembimbingIndustriController::class, 'dashboard'])->name('dashboard');
    Route::get('/requirements', [PembimbingIndustriController::class, 'requirements'])->name('requirements');
    Route::post('/requirements/{id}/validasi', [PembimbingIndustriController::class, 'validasiRequirement'])->name('requirements.validasi');
    Route::get('/logbook', [PembimbingIndustriController::class, 'logbook'])->name('logbook');
    Route::post('/logbook/{id}/validasi', [PembimbingIndustriController::class, 'validasiLogbook'])->name('logbook.validasi');
    Route::get('/penilaian', [PembimbingIndustriController::class, 'penilaian'])->name('penilaian');
    Route::post('/penilaian/{pengajuanId}', [PembimbingIndustriController::class, 'simpanPenilaian'])->name('penilaian.simpan');
});

Route::prefix('kps')->name('kps.')->middleware(['auth', 'role:kps'])->group(function () {
    Route::get('/dashboard', [KpsController::class, 'dashboard'])->name('dashboard');
    Route::get('/penetapan', [KpsController::class, 'penetapan'])->name('penetapan');
    Route::get('/monitoring', [KpsController::class, 'monitoring'])->name('monitoring');
    Route::get('/mahasiswa', [KpsController::class, 'monitoring'])->name('mahasiswa');
    Route::get('/dokumen', [KpsController::class, 'monitoring'])->name('dokumen');
    Route::get('/nilai', [KpsController::class, 'monitoring'])->name('nilai');
});

Route::prefix('dosen')->name('dosen.')->middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
    Route::get('/bimbingan', [DosenController::class, 'bimbingan'])->name('bimbingan');
    Route::post('/bimbingan/{id}/validasi', [DosenController::class, 'validasiBimbingan'])->name('bimbingan.validasi');
    Route::post('/logbook/{id}/validasi', [DosenController::class, 'validasiLogbook'])->name('logbook.validasi');
    Route::get('/dokumen', [DosenController::class, 'dokumen'])->name('dokumen');
    Route::get('/dokumen/{id}/unduh', [DosenController::class, 'unduhDokumen'])->name('dokumen.unduh');
    Route::get('/penilaian', [DosenController::class, 'penilaian'])->name('penilaian');
    Route::post('/penilaian/{pengajuanId}', [DosenController::class, 'simpanPenilaian'])->name('penilaian.simpan');
});