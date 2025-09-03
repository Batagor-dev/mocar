<?php
use Illuminate\Support\Facades\Route;
use Admin\MenuGroup\Http\Controllers\MenuGroupController;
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

Route::prefix('menu-group')->group(function () {
    Route::post('datatables', [MenuGroupController::class, 'dataTable'])->name('menu-group.datatable');
});
Route::resource('menu-group', MenuGroupController::class)->except(['show']);
