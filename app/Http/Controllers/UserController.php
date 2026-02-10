<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
	public function show(Request $request): JsonResponse
	{
		return response()->json($request->user());
	}

	public function update(UserUpdateRequest $request): JsonResponse
	{
		$user = $request->user();
		//    i will add send notification.
		if ($request->filled('email')) {
			$user->email = $request->email;
		}

		if ($request->filled('name')) {
			$user->name = $request->name;
		}

		if ($request->filled('password')) {
			$user->password = $request->password;
		}

		if ($request->hasFile('avatar')) {
			if ($user->avatar) {
				Storage::disk('public')->delete($user->avatar);
			}

			$path = $request->file('avatar')->store('avatars', 'public');
			$user->avatar = $path;
		}

		$user->save();

		return response()->json([
			'message' => 'change',
			'user'    => $user,
		]);
	}
}
