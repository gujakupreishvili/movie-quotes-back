<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\EmailChangeController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
Route::get('/email/change/verify/{token}', [EmailChangeController::class, 'verify'])->name('email.change.verify');

Route::middleware('setlocale')->group(function () {
	Route::post('register/{locale?}', [RegisterController::class, 'register']);
	Route::post('login/{locale?}', [LoginController::class, 'login']);
});
Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('setlocale')->controller(PasswordResetController::class)->group(function (): void {
	Route::post('/forgot-password/{locale?}', 'forgotPassword');
	Route::post('/reset-password', 'resetPassword');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(UserController::class)->group(function (): void {
	Route::get('/user', 'show');
	Route::put('/update/{locale?}', 'update');
});

Route::middleware('setlocale')->controller(GenreController::class)->group(function (): void {
	Route::post('genres', 'store')->name('genres.store');
	Route::get('genres/{locale?}', 'index')->name('genres.index');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(MovieController::class)->group(function (): void {
	Route::post('movie/{locale?}', 'store')->name('movie.store');
	Route::get('movie/{locale?}', 'index')->name('movie.index');
    Route::get('movie/{id}/{locale?}', 'show')->name('movie.show');
	Route::delete('movie/{movie}/{locale?}', 'destroy')->name('movie.destroy');
	Route::put('movie/{movie}/{locale?}', 'update')->name('movie.update');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(QuoteController::class)->group(function (): void {
	Route::post('quote/{locale?}', 'store')->name('quote.store');
	Route::get('quotes/{locale?}', 'index')->name('quote.index');
	Route::get('quote/{id}/{locale?}', 'show')->name('quote.show');
	Route::put('quote/{quote}/{locale?}', 'update')->name('quote.update');
	Route::delete('quote/{quote}/{locale?}', 'destroy')->name('quote.destroy');
	Route::post('quote/{quote}/like/{locale?}', 'like')->name('quote.like');
	Route::post('quote/{quote}/comment/{locale?}', 'storeComment')->name('quote.comment');
});

Route::middleware(['auth:sanctum', 'setlocale'])->controller(NotificationController::class)->group(function (): void {
	Route::get('notifications/{locale?}', 'index')->name('notification.index');
	Route::post('notifications/{id}/read', 'markAsRead')->name('notification.read');
	Route::post('notifications/read-all', 'markAllAsRead')->name('notification.read.all');
});
Broadcast::routes(['middleware' => ['auth:sanctum']]);
