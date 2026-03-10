<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		$locale = app()->getLocale();
		return [
			'id'           => $this->id,
			'title'        => $this->getTranslation('title', $locale),
			'description'  => $this->getTranslation('description', $locale),
			'director'     => $this->getTranslation('director', $locale),
			'release_year' => $this->release_year,
			'genres'       => GenreResource::collection($this->whenLoaded('genres')),
			'poster_url'   => $this->getFirstMediaUrl('posters'),
			'quotes'       => QuoteListResource::collection($this->whenLoaded('quotes')),
            'quotes_count' => $this->quotes_count ?? 0,
		];
	}
}
