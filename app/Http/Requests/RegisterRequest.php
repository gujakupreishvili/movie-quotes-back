<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;

class RegisterRequest extends FormRequest
{
	protected function prepareForValidation()
	{
		$locale = $this->route('locale', 'en');
		App::setLocale($locale);
	}

	public function rules(): array
	{
		return [
			'name'     => 'required|string|min:3|max:15|unique:users,name|regex:/^[a-z0-9]+$/',
			'email'    => 'required|email|max:255|unique:users,email',
			'password' => 'required|string|min:8|max:15|regex:/^[a-z0-9]+$/|confirmed',
			'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
		];
	}

	public function messages(): array
	{
		return [
			'name.min'    => __('register.name.min'),
			'name.max'    => __('register.name.max'),
			'name.unique' => __('register.name.unique'),
			'name.regex'  => __('register.name.regex'),

			'email.email'  => __('register.email.email'),
			'email.unique' => __('register.email.unique'),

			'password.min'       => __('register.password.min'),
			'password.max'       => __('register.password.max'),
			'password.regex'     => __('register.password.regex'),
			'password.confirmed' => __('register.password.confirmed'),

			'avatar.image' => __('register.avatar.image'),
			'avatar.mimes' => __('register.avatar.mimes'),
			'avatar.max'   => __('register.avatar.max'),
		];
	}
}
