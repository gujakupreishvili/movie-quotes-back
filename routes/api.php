<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(GoogleController::class)->group(function (): void {
	Route::get('auth/google', 'redirectToGoogle')->name('redirect.google');
	Route::get('auth/google/callback', 'handleGoogleCallback');
});

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

Route::middleware('setlocale')->group(function () {
	Route::post('register/{locale?}', [RegisterController::class, 'register']);
	Route::post('login/{locale?}', [LoginController::class, 'login']);
});

Route::controller(PasswordResetController::class)->group(function (): void {
	Route::post('/forgot-password', 'forgotPassword');
	Route::post('/reset-password', 'resetPassword');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(UserController::class)->group(function (): void {
	Route::get('/user', 'show');
	Route::put('/update', 'update');
});

Route::middleware('setlocale')->controller(GenreController::class)->group(function (): void {
	Route::post('genres', 'store')->name('genres.store');
	Route::get('genres/{locale?}', 'index')->name('genres.index');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(MovieController::class)->group(function (): void {
	Route::post('movie/{locale?}', 'store')->name('movie.store');
	Route::get('movie/{locale?}', 'index')->name('movie.index');
	Route::delete('movie/{movie}/{locale?}', 'destroy')->name('movie.destroy');
	Route::put('movie/{movie}/{locale?}', 'update')->name('movie.update');
});
