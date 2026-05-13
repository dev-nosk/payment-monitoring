<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/',           [HomeController::class, 'index']);

Route::get('login',       [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login',      [LoginController::class, 'login']);
Route::post('logout',     [LoginController::class, 'logout'])->name('logout');
Route::get('register',    [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register',   [RegisterController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('payments',              [PaymentController::class, 'index'])->middleware('can:payments.view')->name('payments.index');
    Route::get('payments/data',         [PaymentController::class, 'data'])->middleware('can:payments.view')->name('payments.data');
    Route::get('payments/{payment}',    [PaymentController::class, 'show'])->middleware('can:payments.view')->name('payments.show');
    Route::post('payments',             [PaymentController::class, 'store'])->middleware('can:payments.create')->name('payments.store');
    Route::put('payments/{payment}',    [PaymentController::class, 'update'])->middleware('can:payments.edit')->name('payments.update');
    Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->middleware('can:payments.delete')->name('payments.destroy');
});
