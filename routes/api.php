<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BookController;
use Illuminate\Support\Facades\Route;

// ==========================================
// AUTH ROUTES (Token nahi chahiye)
// ==========================================
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);  // Naya user banao
    Route::post('login',    [AuthController::class, 'login']);     // Login karo, token milega
});

// ==========================================
// PROTECTED ROUTES (JWT Token zaroori hai)
// Header mein dalo: Authorization: Bearer <token>
// ==========================================
Route::middleware('jwt.auth')->group(function () {
    Route::post('auth/logout',  [AuthController::class, 'logout']);   // Logout
    Route::get('auth/profile',  [AuthController::class, 'profile']);  // Apni info dekho

    // Books CRUD
    Route::get('books',          [BookController::class, 'index']);    // Saari books
    Route::post('books',         [BookController::class, 'store']);    // Nayi book add karo
    Route::get('books/{id}',     [BookController::class, 'show']);     // Ek book dekho
    Route::put('books/{id}',     [BookController::class, 'update']);   // Book update karo
    Route::delete('books/{id}',  [BookController::class, 'destroy']); // Book delete karo
});
