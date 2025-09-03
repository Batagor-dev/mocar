<?php
use Illuminate\Support\Facades\Route;
use Admin\Menu\Http\Controllers\MenuController;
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
Route::prefix('menu')->group(function () {
    Route::post('datatables', [MenuController::class, 'dataTable'])->name('menu.datatable');
    Route::post('datamenus', [MenuController::class, 'dataMenus'])->name('menu.datamenu');
    Route::post('datamenugroups', [MenuController::class, 'dataMenuGroups'])->name('menu.datamenugroup');
    Route::post('datapermissiongroups', [MenuController::class, 'dataPermissionGroups'])->name('menu.datapermissiongroup');
});

Route::resource('/menu', MenuController::class)->names('menu')->except(['show']);
