<?php

use App\Http\Controllers\Akses;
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

Route::prefix('setting-pass')->group(function () {
    Route::get('/', [Settingpassword::class, 'index']);
    Route::post('/proses', [Settingpassword::class, 'proses']);
});

Route::prefix('akses')->group(function () {
    Route::get('/', [Akses::class, 'index']);
    Route::get('/ajax-list', [Akses::class, 'ajaxlist']);
    Route::post('/ajax-add', [Akses::class, 'ajax_add']);
    Route::get('/show', [Akses::class, 'show']);
    Route::post('/ajax-edit', [Akses::class, 'ajax_edit']);
    Route::get('/hapus', [Akses::class, 'hapus']);
});