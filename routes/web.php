<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', [App\Http\Controllers\FrontController::class, 'home'])->name('home');

Route::get('/car-detail', [App\Http\Controllers\FrontController::class, 'carDetail'])->name('car-detail');

Route::get('/blog', [App\Http\Controllers\FrontController::class, 'blog'])->name('blog');
Route::get('/blog-detail', [App\Http\Controllers\FrontController::class, 'blogDetail'])->name('blog-detail');

// Route ke Contact
Route::get('/contact', [App\Http\Controllers\FrontController::class, 'contact'])->name('contact');

Route::middleware(['auth', 'verified', 'checking.user'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard',    [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
        Route::resource('/banner',  App\Http\Controllers\BannerController::class)->except('show');
        Route::resource('/merek',   App\Http\Controllers\MerekController::class)->except('show');
        Route::resource('/type',    App\Http\Controllers\TypeController::class)->except('show');

        // Car
        Route::post('/car/upload',  [App\Http\Controllers\CarController::class, 'upload'])->name('car.upload');
        Route::resource('/car',     App\Http\Controllers\CarController::class)->except('show');

    });
});
