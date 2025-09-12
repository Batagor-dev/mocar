<?php
use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\ArticleController;
use Modules\Blog\Http\Controllers\ArticleCategoryController;
use Modules\Blog\Http\Controllers\ArticleTagController;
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

Route::prefix('articles')->group(function () {
    Route::post('datatables', [ArticleController::class, 'dataTable'])->name('article.datatable');
    Route::post('datacategories', [ArticleController::class, 'categories'])->name('article.categories');
    Route::post('datatags', [ArticleController::class, 'tags'])->name('article.tags');
    Route::prefix('{article}')->group(function () {
        Route::get('/detail',[ArticleController::class, 'show'])->name('article.detail');
        Route::patch('status',[ArticleController::class, 'status'])->name('article.status');
    });
});

Route::prefix('article-categories')->group(function () {
    Route::post('datatables', [ArticleCategoryController::class, 'dataTable'])->name('article-category.datatable');
});

Route::prefix('article-tags')->group(function () {
    Route::post('datatables', [ArticleTagController::class, 'dataTable'])->name('article-tag.datatable');
});

Route::resource('articles', ArticleController::class)->names('article')->except(['show']);
Route::resource('article-categories', ArticleCategoryController::class)->names('article-category')->except(['show']);
Route::resource('article-tags', ArticleTagController::class)->names('article-tag')->except(['show']);
