<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'login'       => 'required|string',
			'password'    => 'required',
			'remember_me' => 'nullable|boolean',
		];
	}

	public function messages(): array
	{
		return [
			'login.required'    => __('auth.login.required'),
			'password.required' => __('auth.password.required'),
		];
	}
}
