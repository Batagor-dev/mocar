<?php
use Illuminate\Support\Facades\Route;
use Admin\Permission\Http\Controllers\PermissionController;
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
Route::prefix('permission')->group(function () {
    Route::post('datatables', [PermissionController::class, 'dataTable'])->name('permission.datatable');
    Route::post('datapermissiongroup',[PermissionController::class, 'induk'])->name('permission.induk');
});
Route::resource('permission', PermissionController::class)->except(['show']);
