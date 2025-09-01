<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('auth.login');
})->name('home')->middleware('guest');

Route::get('/login', [AuthController::class, 'show_login'])->name('login.form')->middleware('guest');
Route::get('/register', [AuthController::class, 'show_register'])->name('register.form')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('/user')->middleware('auth')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user');
});

Route::prefix('/admin')->middleware(['auth','admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
});
