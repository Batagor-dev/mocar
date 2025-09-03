<?php
use Illuminate\Support\Facades\Route;
use Admin\Role\Http\Controllers\RoleController;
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
Route::prefix('role')->group(function () {
    Route::post('datatables', [RoleController::class, 'dataTable'])->name('role.datatable');
    Route::prefix('{role}')->group(function () {
        Route::prefix('permissions')->group(function () {
            Route::get('/',[RoleController::class, 'permission_create'])->name('role.permission.create');
            Route::post('/data',[RoleController::class, 'permission_data'])->name('role.permission.data');
            Route::put('/',[RoleController::class, 'permission_store'])->name('role.permission.store');
        });
    });
});
Route::resource('role', RoleController::class)->except(['show']);
