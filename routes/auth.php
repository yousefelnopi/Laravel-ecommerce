<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Password Reset Routes
    Route::get('forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [LoginController::class, 'forgotPassword'])->name('password.email');
});

Route::middleware('auth')->group(function () {
    // Logout Route
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // API Routes
    Route::prefix('api')->group(function () {
        Route::post('logout', [LoginController::class, 'apiLogout']);
        Route::get('user', [LoginController::class, 'user']);
        Route::post('validate-credentials', [LoginController::class, 'validateCredentials']);
        Route::get('check-auth', [LoginController::class, 'checkAuth']);
    });
});
