<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'title'         => 'required|array',
			'title.*'       => 'required|string',
			'description'   => 'nullable|array',
			'description.*' => 'string',
			'director'      => 'nullable|array',
			'director.*'    => 'string',
			'release_year'  => 'nullable|integer',
			'genres'        => 'required|array',
			'genres.*'      => 'exists:genres,id',
			'poster'        => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
		];
	}

	public function messages(): array
	{
        return [
			'title.required'   => __('movie.title.required'),
			'title.array'      => __('movie.title.array'),
			'title.*.required' => __('movie.title.lang.required'),
			'title.*.string'   => __('movie.title.lang.string'),

			'description.array'    => __('movie.description.array'),
			'description.*.string' => __('movie.description.lang.string'),

			'director.array'    => __('movie.director.array'),
			'director.*.string' => __('movie.director.lang.string'),

			'release_year.integer' => __('movie.release_year.integer'),

			'genres.required' => __('movie.genres.required'),
			'genres.array'    => __('movie.genres.array'),
			'genres.*.exists' => __('movie.genres.exists'),

			'poster.file'  => __('movie.poster.file'),
			'poster.mimes' => __('movie.poster.mimes'),
			'poster.max'   => __('movie.poster.max'),
		];
	}
}
