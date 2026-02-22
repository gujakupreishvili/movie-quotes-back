<?php

namespace App\Http\Resources;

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
            'id'       => $this->id,
            'quote'    => $this->getTranslation('quote', $locale),
            'movie_id' => $this->movie_id,
            'image'    => $this->getFirstMediaUrl('quote_images'),
            'author'   => [
                'name'   => $this->user->name,
                'avatar' => $this->user->avatar,
            ],
        ];
    }
}
