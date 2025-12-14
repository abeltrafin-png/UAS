<?php

use App\Http\Controllers\Api\MenuController as ApiMenuController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuRoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// All routes are now public.
Route::resource('users', UserController::class);
Route::resource('menus', MenuController::class);
Route::resource('customers', CustomerController::class);
Route::resource('business-units', BusinessUnitController::class);
Route::resource('menu-roles', MenuRoleController::class);