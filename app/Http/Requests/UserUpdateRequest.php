<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'name' => [
				'sometimes',
				'string',
				'min:3',
				'max:15',
				'regex:/^[a-z0-9]+$/',
				Rule::unique('users', 'name')->ignore($this->user()->id),
			],

			'email' => [
				'sometimes',
				'string',
				'email',
				'max:255',
				Rule::unique('users', 'email')->ignore($this->user()->id),
			],

			'password' => [
				'sometimes',
				'string',
				'min:8',
				'max:15',
				'regex:/^[a-z0-9]+$/',
			],

			'avatar' => [
				'sometimes',
				'image',
				'mimes:jpg,jpeg,png,webp',
				'max:2048', 
			],
		];
	}

	public function messages(): array
	{
		return [
			'name.string' => 'Name must be a string.',
			'name.min'    => 'Name must be at least 3 characters.',
			'name.max'    => 'Name must not be more than 15 characters.',
			'name.regex'  => 'Name can only contain lowercase letters and numbers.',
			'name.unique' => 'This name is already taken.',

			'email.string' => 'Email must be a string.',
			'email.email'  => 'Please enter a valid email address.',
			'email.max'    => 'Email must not be more than 255 characters.',
			'email.unique' => 'This email is already taken.',

			'password.string' => 'Password must be a string.',
			'password.min'    => 'Password must be at least 8 characters.',
			'password.max'    => 'Password must not be more than 15 characters.',
			'password.regex'  => 'Password can only contain lowercase letters and numbers.',
		];
	}
}
