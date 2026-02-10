<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:15|unique:users,name|regex:/^[a-z0-9]+$/',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:15|regex:/^[a-z0-9]+$/|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ];
    }

    public function messages(): array
    {
        return [
            'name.min' => 'Name must be at least 3 characters',
            'name.max' => 'Name must not be more than 15 characters',
            'name.unique' => 'This username is already taken',
            'name.regex' => 'Username must contain only lowercase letters and numbers',

            'email.email' => 'The email address is invalid',
            'email.unique' => 'This email is already registered',

            'password.min' => 'Password must be at least 8 characters',
            'password.max' => 'Password must not be more than 15 characters',
            'password.regex' => 'Password must contain only lowercase letters and numbers',

            'avatar.image' => 'Avatar must be an image',
            'avatar.mimes' => 'Avatar must be jpeg, png, jpg or gif',
            'avatar.max' => 'Avatar size must not exceed 2MB',
        ];
    }
}