<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Login;
use App\Http\Controllers\Home;
use App\Http\Controllers\Settingaccount;
use App\Http\Controllers\Settingprofile;
use App\Http\Controllers\Settingpassword;
use App\Http\Controllers\Akses;
use App\Http\Controllers\Programstudi;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\Jenispenelitian;
use App\Http\Controllers\Sumberdata;
use App\Http\Controllers\Dimensiwaktu;
use App\Http\Controllers\Faktapenelitian;
use App\Http\Controllers\Etlupload;
use App\Http\Controllers\Etlproses;
use App\Http\Controllers\Etllog;
use App\Http\Controllers\Kualitasdata;
use App\Http\Controllers\Laporan;

// ============================================================================
// 1. AUTENTIKASI & DASHBOARD UTAMA
// ============================================================================
Route::get('/', [Login::class, 'index']);
Route::get('/home', [Home::class, 'index']);

Route::get('/login', [Login::class, 'index'])->name('login');
Route::post('/login/proses', [Login::class, 'proses']);
Route::get('/login/logout', [Login::class, 'logout']);

// Laporan Penelitian & Akreditasi P3KM
Route::prefix('laporan')->group(function () {
    Route::get('/', [Laporan::class, 'index']);
    Route::get('/ajax-list', [Laporan::class, 'ajaxlist']);
    Route::get('/export-excel', [Laporan::class, 'exportExcel']);
    Route::get('/export-pdf', [Laporan::class, 'exportPdf']);
});

// ============================================================================
// 2. INTEGRASI DATA (ETL)
// ============================================================================
Route::prefix('etl-upload')->group(function () {
    Route::get('/', [Etlupload::class, 'index']);
    Route::get('/ajax-list', [Etlupload::class, 'ajaxlist']);
    Route::post('/simpan', [Etlupload::class, 'simpan']);
    Route::get('/edit', [Etlupload::class, 'edit']);
    Route::post('/update', [Etlupload::class, 'update']);
    Route::get('/hapus', [Etlupload::class, 'hapus']);
    Route::post('/proses-upload', [Etlupload::class, 'prosesUpload']);
});

Route::prefix('etl-proses')->group(function () {
    Route::get('/', [Etlproses::class, 'index']);
    Route::get('/preview-staging', [Etlproses::class, 'previewStaging']);
    Route::post('/jalankan-etl', [Etlproses::class, 'jalankanEtl']);
});

Route::prefix('etl-log')->group(function () {
    Route::get('/', [Etllog::class, 'index']);
    Route::get('/ajax-list', [Etllog::class, 'ajaxlist']);
    Route::get('/show', [Etllog::class, 'show']);
});

// ============================================================================
// 3. DATA MART (STAR SCHEMA: FAKTA & 6 DIMENSI)
// ============================================================================
Route::prefix('fakta-penelitian')->group(function () {
    Route::get('/', [Faktapenelitian::class, 'index']);
    Route::get('/ajax-list', [Faktapenelitian::class, 'ajaxlist']);
    Route::get('/show', [Faktapenelitian::class, 'show']);
    Route::get('/hapus', [Faktapenelitian::class, 'hapus']);
});

Route::prefix('program-studi')->group(function () {
    Route::get('/', [Programstudi::class, 'index']);
    Route::get('/ajax-list', [Programstudi::class, 'ajaxlist']);
    Route::post('/ajax-add', [Programstudi::class, 'ajax_add']);
    Route::get('/show', [Programstudi::class, 'show']);
    Route::post('/ajax-edit', [Programstudi::class, 'ajax_edit']);
    Route::get('/hapus', [Programstudi::class, 'hapus']);
});

Route::prefix('dosen')->group(function () {
    Route::get('/', [Dosen::class, 'index']);
    Route::get('/ajax-list', [Dosen::class, 'ajaxlist']);
    Route::post('/ajax-add', [Dosen::class, 'ajax_add']);
    Route::get('/show', [Dosen::class, 'show']);
    Route::post('/ajax-edit', [Dosen::class, 'ajax_edit']);
    Route::get('/hapus', [Dosen::class, 'hapus']);
});

Route::prefix('mahasiswa')->group(function () {
    Route::get('/', [Mahasiswa::class, 'index']);
    Route::get('/ajax-list', [Mahasiswa::class, 'ajaxlist']);
    Route::post('/ajax-add', [Mahasiswa::class, 'ajax_add']);
    Route::get('/show', [Mahasiswa::class, 'show']);
    Route::post('/ajax-edit', [Mahasiswa::class, 'ajax_edit']);
    Route::get('/hapus', [Mahasiswa::class, 'hapus']);
});

Route::prefix('jenis-penelitian')->group(function () {
    Route::get('/', [Jenispenelitian::class, 'index']);
    Route::get('/ajax-list', [Jenispenelitian::class, 'ajaxlist']);
    Route::post('/ajax-add', [Jenispenelitian::class, 'ajax_add']);
    Route::get('/show', [Jenispenelitian::class, 'show']);
    Route::post('/ajax-edit', [Jenispenelitian::class, 'ajax_edit']);
    Route::get('/hapus', [Jenispenelitian::class, 'hapus']);
});

Route::prefix('sumber-data')->group(function () {
    Route::get('/', [Sumberdata::class, 'index']);
    Route::get('/ajax-list', [Sumberdata::class, 'ajaxlist']);
    Route::post('/ajax-add', [Sumberdata::class, 'ajax_add']);
    Route::get('/show', [Sumberdata::class, 'show']);
    Route::post('/ajax-edit', [Sumberdata::class, 'ajax_edit']);
    Route::get('/hapus', [Sumberdata::class, 'hapus']);
});

Route::prefix('dimensi-waktu')->group(function () {
    Route::get('/', [Dimensiwaktu::class, 'index']);
    Route::get('/ajax-list', [Dimensiwaktu::class, 'ajaxlist']);
});

// ============================================================================
// 4. EVALUASI KUALITAS DATA, HAK AKSES & PENGATURAN
// ============================================================================
Route::prefix('kualitas-data')->group(function () {
    Route::get('/', [Kualitasdata::class, 'index']);
    Route::get('/ajax-list', [Kualitasdata::class, 'ajaxlist']);
    Route::post('/jalankan-uji', [Kualitasdata::class, 'jalankanUji']);
    Route::get('/show', [Kualitasdata::class, 'show']);
});

Route::prefix('akses')->group(function () {
    Route::get('/', [Akses::class, 'index']);
    Route::get('/ajax-list', [Akses::class, 'ajaxlist']);
    Route::post('/ajax-add', [Akses::class, 'ajax_add']);
    Route::get('/show', [Akses::class, 'show']);
    Route::post('/ajax-edit', [Akses::class, 'ajax_edit']);
    Route::get('/hapus', [Akses::class, 'hapus']);
});

Route::prefix('setting-account')->group(function () {
    Route::get('/', [Settingaccount::class, 'index']);
    Route::post('/proses', [Settingaccount::class, 'proses']);
    Route::post('/upload-foto', [Settingaccount::class, 'upload_foto']);
});

Route::prefix('setting-profile')->group(function () {
    Route::get('/', [Settingprofile::class, 'index']);
    Route::post('/proses', [Settingprofile::class, 'proses']);
    Route::post('/upload-foto', [Settingprofile::class, 'upload_foto']);
});

Route::prefix('setting-password')->group(function () {
    Route::get('/', [Settingpassword::class, 'index']);
    Route::post('/proses', [Settingpassword::class, 'proses']);
});