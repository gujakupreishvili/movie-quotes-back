<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\RegisterResource;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
	public function register(RegisterRequest $request, $locale = null): JsonResponse
	{
		$data = $request->validated();

		if ($request->hasFile('avatar')) {
			$path = $request->file('avatar')->store('avatars', 'public');
			$data['avatar'] = $path;
		} else {
			$data['avatar'] = 'avatars/default-avatar.png';
		}

		$user = User::create($data);

		event(new Registered($user));
		$user->sendEmailVerificationNotification($locale);

		return response()->json([
			'status'  => 'success',
			'message' => __('register.success'),
			'user'    => new RegisterResource($user),
		], 201);
	}
}
