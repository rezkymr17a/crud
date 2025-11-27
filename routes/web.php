<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\AuthController;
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

Route::get('/', function () {
    return view('welcome');

});
// Route::resource('konten', controller: KontenController::class);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {

    Route::get('/konten', [KontenController::class, 'index'])->name('konten.index');

    Route::get('/konten/create', [KontenController::class, 'create'])->name('konten.create');

    Route::post('/konten', [KontenController::class, 'store'])->name('konten.store');

    Route::get('/konten/{id}/edit', [KontenController::class, 'edit'])->name('konten.edit');

    Route::put('/konten/{id}', [KontenController::class, 'update'])->name('konten.update');

    Route::delete('/konten/{id}', [KontenController::class, 'destroy'])->name('konten.destroy');

});
