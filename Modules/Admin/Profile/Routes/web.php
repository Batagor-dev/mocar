<?php
use Illuminate\Support\Facades\Route;
use Admin\Profile\Http\Controllers\ProfileController;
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
Route::prefix('profile')->group(function () {
    Route::get('/',[ProfileController::class, 'index'])->name('profile.index');
    Route::post('/',[ProfileController::class, 'store'])->name('profile.store');
    Route::put('photo',[ProfileController::class, 'photo'])->name('profile.photo');
    Route::put('password',[ProfileController::class, 'change_password'])->name('profile.password');
});
