<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
	/** @use HasFactory<\Database\Factories\UserFactory> */
	use HasApiTokens, HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'email',
		'password',
		'avatar',
		'google_id',
		'email_verified_at',
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var list<string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'email_verified_at' => 'datetime',
			'password'          => 'hashed',
		];
	}

	public function getAvatarAttribute($value): string
	{
		if ($value && (str_starts_with($value, 'http://') || str_starts_with($value, 'https://'))) {
			return $value;
		}
		return $value ? asset('storage/' . $value) : '';
	}

	public function movies(): HasMany
	{
		return $this->hasMany(Movie::class);
	}

	public function sendEmailVerificationNotification($locale = null): void
	{
		$this->notify(new VerifyEmailNotification($locale));
	}

	public function sendPasswordResetNotification($token, $locale = null): void
	{
		$this->notify(new ResetPasswordNotification($token, $locale));
	}

	public function quotes(): HasMany
	{
		return $this->hasMany(Quote::class);
	}

	public function likes(): HasMany
	{
		return $this->hasMany(Like::class);
	}

	public function comments(): HasMany
	{
		return $this->hasMany(Comment::class);
	}
}
