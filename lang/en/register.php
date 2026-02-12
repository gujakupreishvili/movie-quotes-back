<?php

return [
    'name' => [
        'min' => 'Name must be at least 3 characters',
        'max' => 'Name must not be more than 15 characters',
        'unique' => 'This username is already taken',
        'regex' => 'Username must contain only lowercase letters and numbers',
    ],

    'email' => [
        'email' => 'The email address is invalid',
        'unique' => 'This email is already registered',
    ],

    'password' => [
        'min' => 'Password must be at least 8 characters',
        'max' => 'Password must not be more than 15 characters',
        'regex' => 'Password must contain only lowercase letters and numbers',
        'confirmed' => 'Password confirmation does not match',
    ],

    'avatar' => [
        'image' => 'Avatar must be an image',
        'mimes' => 'Avatar must be jpeg, png, jpg or gif',
        'max' => 'Avatar size must not exceed 2MB',
    ],
    'success' => 'User registered successfully',
];