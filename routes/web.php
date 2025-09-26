<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TransactionController;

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
    Route::get('/pay', [UserController::class, 'pay_page'])->name('user.pay');
    Route::get('/investment', [UserController::class, 'investment_page'])->name('user.investment');
    Route::get('/transfer', [UserController::class, 'transfer_page'])->name('user.transfer');
    Route::get('/cards', [UserController::class, 'cards_page'])->name('user.cards');
    Route::get('/settings', [UserController::class, 'settings_page'])->name('user.settings');
    Route::get('/support', [UserController::class, 'support_page'])->name('user.support');
    Route::get('/ticket', [TicketController::class, 'create'])->name('user.create.ticket');
    Route::post('/ticket', [TicketController::class, 'store'])->name('user.store.ticket');
});

Route::prefix('/admin')->middleware(['auth','admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::put('/update-profile', [AdminController::class, 'update_profile'])->name('admin.update.profile');

    Route::get('/users', [AdminController::class, 'create_user'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'store_user'])->name('admin.add.user');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('admin.add.transaction');
    Route::get('/transactions/{id}', [TransactionController::class, 'edit'])->name('admin.edit.transaction');
    Route::put('/transactions/{id}', [TransactionController::class, 'update'])->name('admin.update.transaction');
    Route::delete('/transactions/{id}', [TransactionController::class, 'delete'])->name('admin.delete.transaction');

    Route::get('/tickets/{id}', [TicketController::class, 'edit'])->name('admin.edit.ticket');
    Route::put('/tickets/{id}', [TicketController::class, 'update'])->name('admin.update.ticket');

});
