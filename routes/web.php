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
use App\Http\Controllers\SuperAdminController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{id}/role', [SuperAdminController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{id}', [SuperAdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('/master', [SuperAdminController::class, 'master'])->name('master');
    Route::post('/master/instansi', [SuperAdminController::class, 'storeInstansi'])->name('master.instansi.store');
    Route::post('/master/dosen', [SuperAdminController::class, 'storeDosen'])->name('master.dosen.store');

    Route::get('/monitoring', [SuperAdminController::class, 'monitoring'])->name('monitoring');
});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.mahasiswa'))->name('dashboard');

    Route::get('/pengajuan', [PengajuanPklController::class, 'index'])->name('pengajuan');
    Route::post('/surat-pengantar', [PengajuanPklController::class, 'storeSuratPengantar'])->name('surat_pengantar.store');
    Route::post('/pengajuan', [PengajuanPklController::class, 'storePengajuan'])->name('pengajuan.store');
    Route::get('/direktori', [PengajuanPklController::class, 'direktori'])->name('direktori');

    Route::get('/logbook', [LogbookController::class, 'index'])->name('logbook');
    Route::post('/logbook', [LogbookController::class, 'store'])->name('logbook.store');

    Route::get('/dokumen', [DokumenPklController::class, 'index'])->name('dokumen');
    Route::post('/dokumen/upload-form', [DokumenPklController::class, 'uploadForm'])->name('dokumen.uploadForm');
    Route::post('/dokumen/repository', [DokumenPklController::class, 'storeRepository'])->name('dokumen.repository');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.readAll');

    Route::get('/profil', [ProfilMahasiswaController::class, 'index'])->name('profil');
    Route::post('/profil/update', [ProfilMahasiswaController::class, 'update'])->name('profil.update');
    Route::post('/profil/password', [ProfilMahasiswaController::class, 'updatePassword'])->name('profil.password');

    Route::get('/laporan', [LaporanNilaiController::class, 'index'])->name('laporan');
    Route::get('/laporan/pratinjau', [LaporanNilaiController::class, 'pratinjau'])->name('laporan.pratinjau');

    Route::post('/pengajuan/cache-file', [PengajuanPklController::class, 'cacheFileLoA'])->name('pengajuan.cache_file');

    Route::get('/pengajuan/{id}/cetak-surat-pengantar', [PengajuanPklController::class, 'cetakSuratPengantar'])
    ->name('pengajuan.cetakSurat');
});

Route::get('/admin-prodi/dashboard', [AdminProdiController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin_prodi'])
    ->name('adminprodi.dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin_prodi'])->group(function () {
    Route::get('/dashboard', [AdminProdiController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [AdminProdiController::class, 'pengajuan'])->name('pengajuan');
    Route::post('/pengajuan/{id}/verifikasi', [AdminProdiController::class, 'verifikasiPengajuan'])->name('pengajuan.verifikasi');
    Route::get('/pengajuan/{id}/berkas', [AdminProdiController::class, 'lihatBerkas'])->name('pengajuan.berkas');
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

Route::middleware(['auth', 'role:kps'])->prefix('kps')->name('kps.')->group(function () {
    Route::get('/dashboard', [KpsController::class, 'dashboard'])->name('dashboard');
    Route::get('/penetapan', [KpsController::class, 'penetapan'])->name('penetapan');
    Route::post('/penetapan/{id}', [KpsController::class, 'simpanPenetapan'])->name('penetapan.simpan');
    Route::get('/monitoring', [KpsController::class, 'monitoring'])->name('monitoring');
    Route::get('/mahasiswa', [KpsController::class, 'mahasiswa'])->name('mahasiswa');
    Route::get('/dokumen', [KpsController::class, 'laporan'])->name('dokumen');
    Route::get('/laporan', [KpsController::class, 'laporan'])->name('laporan');
    Route::get('/nilai', [KpsController::class, 'nilai'])->name('nilai');
    Route::post('/nilai/{pengajuanId}/sahkan', [KpsController::class, 'sahkanNilai'])->name('nilai.sahkan');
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