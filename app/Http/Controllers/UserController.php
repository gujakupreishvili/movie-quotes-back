<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;
use App\Notifications\VerifyNewEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Pest\Support\Str;

class UserController extends Controller
{
	public function show(): JsonResponse
	{
		return response()->json(request()->user());
	}

	public function update(UserUpdateRequest $request, string $locale): JsonResponse
	{
		$user = $request->user();

        if ($request->filled('email') && $request->email !== $user->email) {
            $token = Str::random(64);

            Cache::put("email_verify_{$token}", [
                'user_id' => $user->id,
                'email'   => $request->email,
                'locale'  => $locale,
            ], now()->addDays(7));

            $user->notify(new VerifyNewEmail($token, $locale));

            return response()->json([
                'message' => 'Verification email sent to your new address.',
            ]);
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
			'message' => __('user.change'),
			'user'    => $user,
		]);
	}
}
