<?php
use Illuminate\Support\Facades\Route;
use Admin\PermissionGroup\Http\Controllers\PermissionGroupController;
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
Route::prefix('permission-group')->group(function () {
    Route::post('datatables', [PermissionGroupController::class, 'dataTable'])->name('permission-group.datatable');
    Route::post('datapermissiongroup',[PermissionGroupController::class, 'induk'])->name('permission-group.induk');
});
Route::resource('permission-group', PermissionGroupController::class)->except(['show']);
