<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\RegisterResource;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;

class RegisterController extends Controller
{
	public function register(RegisterRequest $request): JsonResponse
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

		return response()->json([
			'status'  => 'success',
			'message' => 'User registered successfully',
			'user'    => new RegisterResource($user),
		], 201);
	}
}
