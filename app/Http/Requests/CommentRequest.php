<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'content' => 'required|string|max:1000',
		];
	}

	public function messages(): array
	{
		return [
			'content.required' => __('quote.content.required'),
			'content.string'   => __('quote.content.string'),
			'content.max'      => __('quote.content.max'),
		];
	}
}
