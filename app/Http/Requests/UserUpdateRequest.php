<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{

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
			'name.string' => __('user.name.string'),
			'name.min'    => __('user.name.min'),
			'name.max'    => __('user.name.max'),
			'name.regex'  => __('user.name.regex'),
			'name.unique' => __('user.name.regex'),
            'name.unique' => __('user.name.unique'),

			'email.string' => __('user.email.string'),
			'email.email'  => __('user.email'),
			'email.max'    => __('user.email.max'),
			'email.unique' => __('user.email.unique'),

			'password.string' => __('user.password.string'),
			'password.min'    => __('user.password.min'),
			'password.max'    => __('user.password.max'),
			'password.regex'  => __('user.password.regex'),
		];
	}
}
