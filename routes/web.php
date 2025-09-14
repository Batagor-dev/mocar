<?php

use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\SitemapGenerator;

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

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/car/{slug}', [App\Http\Controllers\HomeController::class, 'carDetail'])->name('car.detail');

Route::prefix('blog')->group(function () {
    Route::get('/', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
    Route::get('/{blog}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog-detail');
});

// Route ke Contact
Route::get('/contact', [App\Http\Controllers\FrontController::class, 'contact'])->name('contact');

Route::get('/sitemap.xml', function () {
    SitemapGenerator::create(config('app.url'))
        ->writeToFile(public_path('sitemap.xml'));

    return response()->download(public_path('sitemap.xml'));
});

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
