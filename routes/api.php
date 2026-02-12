<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(GoogleController::class)->group(function (): void {
	Route::get('auth/google', 'redirectToGoogle')->name('redirect.google');
	Route::get('auth/google/callback', 'handleGoogleCallback');
});

Route::middleware('setlocale')->group(function () {
	Route::post('register/{locale?}', [RegisterController::class, 'register']);
	Route::post('login/{locale?}', [LoginController::class, 'login']);
});

// Almost there! Just need to connect the frontend part before it's done
// Route::controller(PasswordResetController::class)->group(function (): void {
// 	Route::post('/forgot-password', 'forgotPassword');
// 	Route::post('/reset-password', 'resetPassword');
// });

Route::middleware(['auth:sanctum', 'setlocale'])->controller(UserController::class)->group(function (): void {
	Route::get('/user', 'show');
	Route::put('/update', 'update');
});
