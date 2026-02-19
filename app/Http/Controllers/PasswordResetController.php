<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Pest\Support\Str;

class PasswordResetController extends Controller
{
	public function forgotPassword(ForgotPasswordRequest $request, $locale = null): JsonResponse
	{
		$email = $request->input('email');

		$locale = $locale ?? 'en';

		$status = Password::sendResetLink(
			['email' => $email],
			function ($user, string $token) use ($locale): void {
				$user->sendPasswordResetNotification($token, $locale);
			}
		);

		return $status === Password::RESET_LINK_SENT
		   ? response()->json(['status' => __($status)], 200)
		   : response()->json(['email' => __($status)], 400);
	}

	public function resetPassword(ResetPasswordRequest $request): JsonResponse
	{
		$status = Password::reset(
			$request->only('email', 'password', 'password_confirmation', 'token'),
			function (User $user, string $password) {
				$user->forceFill([
					'password'       => Hash::make($password),
					'remember_token' => Str::random(60),
				])->save();

				event(new PasswordReset($user));
			}
		);

		if ($status === Password::PASSWORD_RESET) {
			return response()->json([
				'message' => 'Password has been reset successfully.',
			], 200);
		} else {
			return response()->json([
				'message' => 'Failed to reset password.',
				'errors'  => ['email' => [__($status)]],
			], 422);
		}
	}
}
