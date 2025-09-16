<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\profilesController;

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
    return view('submit');
});































Route::get('/submit', [profilesController::class, 'dashboard'])->name('submit');

Route::post('/login', [profilesController::class, 'login'])->name('login.submit');
Route::post('/register', [profilesController::class, 'register'])->name('register.submit');
Route::get('/logout', [profilesController::class, 'logout'])->name('logout');
Route::post('/update-user/{id}', [profilesController::class, 'updateUser'])->name('update.user');
Route::get('/delete-user/{id}', [profilesController::class, 'deleteUser'])->name('delete.user');

