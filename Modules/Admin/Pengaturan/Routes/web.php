<?php
use Illuminate\Support\Facades\Route;
use Admin\Pengaturan\Http\Controllers\PengaturanUmumController;
use Admin\Pengaturan\Http\Controllers\PengaturanSEOController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::prefix('pengaturan-umum')->group(function () {
    Route::get('/',[PengaturanUmumController::class, 'index'])->name('pengaturan-umum.index');
    Route::put('/',[PengaturanUmumController::class, 'update'])->name('pengaturan-umum.update');
});

Route::prefix('pengaturan-seo')->group(function () {
    Route::get('/',[PengaturanSEOController::class, 'index'])->name('pengaturan-seo.index');
    Route::put('/',[PengaturanSEOController::class, 'update'])->name('pengaturan-seo.update');
});
