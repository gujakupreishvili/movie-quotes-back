<?php

return [
	'name' => [
		'string' => 'Name must be a string.',
		'min'    => 'Name must be at least 3 characters.',
		'max'    => 'Name must not be more than 15 characters.',
		'regex'  => 'Name can only contain lowercase letters and numbers.',
		'unique' => 'This name is already taken.',
	],

	'email' => [
		'string' => 'Email must be a string.',
		'email'  => 'Please enter a valid email address.',
		'max'    => 'Email must not be more than 255 characters.',
		'unique' => 'This email is already taken.',
	],

	'password' => [
		'string' => 'Password must be a string.',
		'min'    => 'Password must be at least 8 characters.',
		'max'    => 'Password must not be more than 15 characters.',
		'regex'  => 'Password can only contain lowercase letters and numbers.',
	],
    'change' => 'Change successfully '
];

