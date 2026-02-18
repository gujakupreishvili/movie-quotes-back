<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
	public function verify(Request $request, $id, $hash): RedirectResponse
	{
		$user = User::findOrFail($id);
		$locale = $request->query('locale');

		$localePrefix = $locale === 'ka' ? '/ka' : '';

		if (!$request->hasValidSignature()) {
			return redirect((config('app.frontend_url')) . $localePrefix . '/login?error=link-expired');
		}

		if (!hash_equals($hash, sha1($user->getEmailForVerification()))) {
			return redirect((config('app.frontend_url')) . $localePrefix . '/login?error=invalid-link');
		}

		if (!$user->hasVerifiedEmail()) {
			$user->markEmailAsVerified();
		}

		return redirect((config('app.frontend_url')) . $localePrefix . '?modal=isActivated');
	}
}
