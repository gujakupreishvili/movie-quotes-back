<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteListResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		$locale = app()->getLocale();
		return [
			'id'             => $this->id,
			'quote'          => $this->getTranslation('quote', $locale),
			'image'          => $this->getFirstMediaUrl('quote_images'),
			'likes_count'    => $this->likes_count ?? 0,
			'comments_count' => $this->comments_count ?? 0,
            'is_liked' => $this->likes->where('user_id', auth()->id())->whereNull('deleted_at')->isNotEmpty(),

		];
	}
}
