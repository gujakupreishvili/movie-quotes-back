<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::controller(GoogleController::class)->group(function () {
	Route::get('auth/google', 'redirectToGoogle')->name('redirect.google');
	Route::get('auth/google/callback', 'handleGoogleCallback');
});

Route::post('register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
