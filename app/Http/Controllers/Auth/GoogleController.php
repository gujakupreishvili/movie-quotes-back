<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
	public function redirectToGoogle(): RedirectResponse
	{
		return Socialite::driver('google')->redirect();
	}

	public function handleGoogleCallback(): RedirectResponse
	{
		$googleUser = Socialite::driver('google')->user();
		$user = User::where('google_id', $googleUser->getId())->first();
		if (!$user) {
			$user = User::where('email', $googleUser->getEmail())->first();
		}

		if (!$user) {
			$user = User::create([
				'name'              => $googleUser->getName(),
				'email'             => $googleUser->getEmail(),
				'google_id'         => $googleUser->getId(),
				'password'          => bcrypt(uniqid()),
				'email_verified_at' => now(),
				'avatar'            => $googleUser->getAvatar(),
			]);
		} else {
			$updateData = [];

			if (!$user->google_id) {
				$updateData['google_id'] = $googleUser->getId();
			}

			if (!$user->avatar) {
				$updateData['avatar'] = $googleUser->getAvatar();
			}

			if (!$user->email_verified_at) {
				$updateData['email_verified_at'] = now();
			}

			if (!empty($updateData)) {
				$user->update($updateData);
			}
		}

		Auth::login($user);
		$token = $user->createToken('google-login')->plainTextToken;

		return redirect((config('app.frontend_url'))  . '/news-feed?token=' . $token);
	}
}
