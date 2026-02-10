<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Socialite;

class GoogleController extends Controller
{
	public function redirectToGoogle(): RedirectResponse
	{
		return Socialite::driver('google')->redirect();
	}

	public function handleGoogleCallback(): SocialiteUser
	{
        return Socialite::driver('google')->user();
	}
}
