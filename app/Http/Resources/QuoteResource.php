<?php

namespace App\Http\Resources;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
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
			'id'          => $this->id,
			'quote'       => $this->getTranslation('quote', $locale),
			'movie_id'    => $this->movie_id,
			'image'       => $this->getFirstMediaUrl('quote_images'),
			'likes_count' => $this->likes_count ?? 0,
            'is_liked' => $this->likes->where('user_id', auth()->id())->whereNull('deleted_at')->isNotEmpty(),
			'author'      => [
				'name'           => $this->user->name,
				'avatar'         => $this->user->avatar,
			],
			'comments_count' => $this->comments_count ?? 0,
			'comments'       => $this->comments->map(function (Comment $comment) {
				return [
					'id'      => $comment->id,
					'content' => $comment->content,
					'user'    => [
						'name'   => $comment->user->name,
						'avatar' => $comment->user->avatar,
					],
				];
			}),
			'movie_id'    => $this->movie_id,
			'movie_title' => $this->whenLoaded('movie', fn (): string => $this->movie->getTranslation('title', $locale)),
			'release_year'  => $this->whenLoaded('movie', fn (): int  => $this->movie->release_year),
		];
	}
}
