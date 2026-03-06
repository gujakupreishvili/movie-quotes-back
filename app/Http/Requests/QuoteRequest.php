<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'quote.en'       => 'required|string',
			'quote.ka'       => 'required|string',
			'movie_id'       => [
				'required',
				'exists:movies,id',
				Rule::exists('movies', 'id')
					->where('user_id', auth()->id()),
			],
			'quote_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
		];
	}

	public function messages(): array
	{
		return [
			'quote.en.required'    => __('quote.quote.en.required'),
			'quote.en.string'      => __('quote.quote.en.string'),
			'quote.ka.required'    => __('quote.quote.ka.required'),
			'quote.ka.string'      => __('quote.quote.ka.string'),
			'movie_id.required'    => __('quote.movie_id.required'),
			'movie_id.exists'      => __('quote.movie_id.exists'),
			'quote_image.required' => __('quote.quote_image.required'),
			'quote_image.image'    => __('quote.quote_image.image'),
			'quote_image.mimes'    => __('quote.quote_image.mimes'),
			'quote_image.max'      => __('quote.quote_image.max'),
		];
	}
}
