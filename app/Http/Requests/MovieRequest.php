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
			'title.required'   => 'The movie title is required.',
			'title.array'      => 'The movie title must be an array.',
			'title.*.required' => 'The movie title for each language is required.',
			'title.*.string'   => 'The movie title must be a string.',

			'description.array'    => 'The description must be an array.',
			'description.*.string' => 'The description must be a string.',

			'director.array'    => 'The director must be an array.',
			'director.*.string' => 'The director must be a string.',

			'release_year.integer' => 'The release year must be an integer.',

			'genres.required' => 'The movie genres are required.',
			'genres.array'    => 'The genres must be an array.',
			'genres.*.exists' => 'The selected genre does not exist.',

			'poster.file'      => 'The poster must be a valid file.',
			'poster.mimes'     => 'The poster must be a file of type: jpg, jpeg, png.',
			'poster.max'       => 'The poster may not be greater than 2MB.',
		];
	}
}
