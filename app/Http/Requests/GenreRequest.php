<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenreRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'name'     => 'required|array',
			'name.*'   => 'required|string',
		];
	}

	public function messages(): array
	{
		return [
			'name.required'   => __('genre.name.required'),
			'name.array'      => __('genre.name.array'),
			'name.*.required' => __('genre.name.lang.required'),
			'name.*.string'   => __('genre.name.lang.string'),
		];
	}
}
