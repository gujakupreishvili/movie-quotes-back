<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EmailChangeController extends Controller
{
    public function verify( string $token ,)
    {
        $data = Cache::get("email_verify_{$token}");



        $localePrefix = ($data['locale'] ?? 'en') === 'ka' ? '/ka' : '';

        if (!$data) {
            return redirect(config('app.frontend_url') . $localePrefix . '/profile?email=invalid');
        }

        $user = User::find($data['user_id']);

        if (!$user) {
            return redirect(config('app.frontend_url') . $localePrefix . '/profile?email=invalid');
        }

        $user->email = $data['email'];
        $user->save();

        Cache::forget("email_verify_{$token}");

        return redirect(config('app.frontend_url') . $localePrefix . '/profile?email=verified');
    }
}