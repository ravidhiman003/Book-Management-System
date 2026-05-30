<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('books.index'));

// Auth pages (sirf guest ke liye - already logged in users nahi jaayenge)
Route::middleware('guest')->group(function () {
    Route::get('login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('login',    [AuthController::class, 'login']);
    Route::get('register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Books pages (login zaroori hai)
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)->except(['show']);
});
