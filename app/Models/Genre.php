<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Genre extends Model
{
	use HasTranslations;

	protected $fillable = ['name'];

	public $translatable = ['name'];

	public function movies(): BelongsToMany
	{
		return $this->belongsToMany(Movie::class);
	}
}
