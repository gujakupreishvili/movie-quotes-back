<?php

return [
	'title' => [
		'required' => 'The movie title is required.',
		'array'    => 'The movie title must be an array.',
		'string'   => 'The movie title must be a string.',
		'lang'     => [
			'required' => 'The movie title for each language is required.',
			'string'   => 'The movie title for each language must be a string.',
		],
	],

	'description' => [
		'array'  => 'The description must be an array.',
		'string' => 'The description must be a string.',
		'lang'   => [
			'string' => 'The description for each language must be a string.',
		],
	],

	'director' => [
		'array'  => 'The director must be an array.',
		'string' => 'The director must be a string.',
		'lang'   => [
			'string' => 'The director for each language must be a string.',
		],
	],

	'release_year' => [
		'integer' => 'The release year must be an integer.',
	],

	'genres' => [
		'required' => 'The movie genres are required.',
		'array'    => 'The genres must be an array.',
		'exists'   => 'The selected genre does not exist.',
	],

	'poster' => [
		'file'  => 'The poster must be a valid file.',
		'mimes' => 'The poster must be a file of type: jpg, jpeg, png.',
		'max'   => 'The poster may not be greater than 2MB.',
	],
	'create' => 'create successfully',
	'get'    => 'get successfully',
	'remove' => 'remove successfully',
	'update' => 'update successfully ',
];
