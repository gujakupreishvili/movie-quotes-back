<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $rememberMe = $validated['remember_me'] ?? false;

        $fieldType = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (!Auth::attempt(
            [$fieldType => $validated['login'], 'password' => $validated['password']],
            $rememberMe
        )) {
            throw ValidationException::withMessages([
                'login' => __("auth.failed"),
            ]);
        }

        $user = Auth::user();

        if (!$user->hasVerifiedEmail()) {
            Auth::logout();
            throw ValidationException::withMessages([
                'login' => __("auth.unverified"),
            ]);
        }

        $user->tokens()->delete();

        $tokenName = 'auth-token';
        $expiresAt = $rememberMe ? now()->addDays(30) : now()->addDay();

        $token = $user->createToken($tokenName, ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => __("auth.successful"),
            'user' => $user,
            'token' => $token,
            'remember_me' => $rememberMe,
        ]);
    }
}