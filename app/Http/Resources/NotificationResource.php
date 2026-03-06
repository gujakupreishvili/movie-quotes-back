<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{

    public function toArray($request): array
    {
        $locale = app()->getLocale();
        $message = $this->data['message'];
        return [
        'id'         => $this->id,
        'type'       => $this->data['type'],
        'message'    => is_array($message) ? ($message[$locale] ?? $message['en']) : $message,
        'user'       => $this->data['user'],
        'quote_id'   => $this->data['quote_id'],
        'read_at'    => $this->read_at,
        'created_at' => $this->created_at,
    ];
    }
}