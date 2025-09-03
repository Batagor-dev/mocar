<?php

use Illuminate\Support\Facades\Route;
use Admin\User\Http\Controllers\UserController;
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

Route::prefix('user')->group(function () {
    Route::post('datatables', [UserController::class, 'dataTable'])->name('user.datatable');
    Route::post('dataroles',[UserController::class, 'role_data'])->name('user.role.data');
    Route::prefix('{user}')->group(function () {
        Route::get('profile',[UserController::class, 'show'])->name('user.show');
        Route::patch('status',[UserController::class, 'status'])->name('user.status');
        Route::prefix('role')->group(function () {
            Route::get('/',[UserController::class, 'role_create'])->name('user.role.create');
            Route::post('/',[UserController::class, 'role_store'])->name('user.role.store');
        });
        Route::prefix('profile')->group(function () {
            Route::post('/',[UserController::class, 'profile'])->name('user.profile');
            Route::put('photo',[UserController::class, 'photo'])->name('user.photo');
            Route::put('password',[UserController::class, 'change_password'])->name('user.password');
        });
    });
});
Route::resource('user', UserController::class)->except(['show']);
