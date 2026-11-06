<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Home;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PindahHalaman;
use App\Http\Controllers\InputController;
use App\Http\Controllers\Login;
use App\Http\Controllers\PTController;
use App\Http\Controllers\Settingaccount;
use App\Http\Controllers\Settingpassword;
use App\Http\Controllers\Settingprofile;

Route::group([], function () {
    Route::get('/', [Home::class, 'index']);
    Route::get('/home', [Home::class, 'index']);
});

Route::prefix('login')->group(function () {
    Route::get('/', [Login::class, 'index']);
    Route::post('/proses', [Login::class, 'proses']);
    Route::get('/logout', [Login::class, 'logout']);
});

Route::prefix('setting-account')->group(function () {
    Route::get('/', [Settingaccount::class, 'index']);
    Route::post('/proses', [Settingaccount::class, 'proses']);
    Route::post('/upload', [Settingaccount::class, 'upload_foto']);
});

Route::prefix('setting-profile')->group(function () {
    Route::get('/', [Settingprofile::class, 'index']);
    Route::post('/proses', [Settingprofile::class, 'proses']);
    Route::post('/upload', [Settingprofile::class, 'upload_foto']);
});

Route::prefix('setting-password')->group(function () {
    Route::get('/', [Settingpassword::class, 'index']);
    Route::post('/proses', [Settingpassword::class, 'proses']);
});

Route::prefix('produk')->group(function () {
    Route::get('/', [ProdukController::class, 'index']);
    Route::get('/promo', [ProdukController::class, 'promo']);
});

// Route::get('/pindah', [PindahHalaman::class, 'index']);
Route::prefix('pindah')->group(function () {
    Route::get('/', [PindahHalaman::class, 'index']);
    Route::get('/detail', [PindahHalaman::class, 'detail']);
});

Route::prefix('formulir')->group(function () {
    Route::get('/', [InputController::class, 'index']);
    Route::get('/hasil-get', [InputController::class, 'prosesGet']);
    Route::post('/hasil-post', [InputController::class, 'prosesPost']);
    Route::get('/detail/{id}', [InputController::class, 'detail']);
});

Route::prefix('pt')->group(function () {
    Route::get('/', [PTController::class, 'index']);
    Route::get('/ajax-list', [PTController::class, 'ajaxlist']);
    Route::post('/ajax-add', [PTController::class, 'ajax_add']);
    Route::get('/show', [PTController::class, 'show']);
    Route::post('/ajax-edit', [PTController::class, 'ajax_edit']);
    Route::get('/hapus', [PTController::class, 'hapus']);
});